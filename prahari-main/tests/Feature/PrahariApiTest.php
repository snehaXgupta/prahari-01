<?php

namespace Tests\Feature;

use App\Models\Cases;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Prahari;
use App\Models\Withdrawal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrahariApiTest extends TestCase
{
    use RefreshDatabase;

    protected $prahari;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a Prahari
        $this->prahari = Prahari::create([
            'prahari_uid' => 'PRH123456',
            'name' => 'John Doe',
            'mobile' => '9876543210',
            'adhaar_number' => '123456789012',
            'bank_account_number' => '98765432101234',
            'ifsc_code' => 'SBIN0001234',
            'adhaar_status' => 'Verified',
            'status' => 'Active',
        ]);

        // Generate Sanctum token
        $this->token = $this->prahari->createToken('prahari_token')->plainTextToken;
    }

    /** @test */
    public function unauthenticated_user_cannot_access_endpoints()
    {
        $this->getJson('/api/getStats')->assertStatus(401);
        $this->getJson('/api/getTransactions')->assertStatus(401);
        $this->getJson('/api/cases')->assertStatus(401);
        $this->postJson('/api/cases/store')->assertStatus(401);
        $this->getJson('/api/categories')->assertStatus(401);
        $this->postJson('/api/withdrawals/request')->assertStatus(401);
    }

    /** @test */
    public function user_can_get_stats_and_transactions_using_bearer_token()
    {
        // Seed category
        $category = Category::create([
            'type' => 'Speeding',
            'amount' => 500
        ]);

        // Seed Cases
        Cases::create([
            'case_uid' => 'CASE1111',
            'prahari_id' => $this->prahari->id,
            'category_id' => $category->id,
            'vehicle_number' => 'AB-12-CD-3456',
            'location' => 'Highway 1',
            'status' => 'Closed',
            'approval_status' => 'Approved',
            'violation_datetime' => now(),
            'evidence_file' => 'pending.jpg',
        ]);

        // Seed Payment (Earning)
        Payment::create([
            'prahari_id' => $this->prahari->id,
            'amount_paid' => 200.00,
            'status' => 'Approved',
            'date' => now()->subDay(),
        ]);

        // Test getStats with Header
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/getStats');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'stats' => [
                        'total_cases',
                        'approved_cases',
                        'wallet_balance',
                    ],
                    'transactions',
                ]
            ]);

        $this->assertEquals(200.00, $response->json('data.stats.wallet_balance'));
    }

    /** @test */
    public function user_can_get_stats_and_transactions_using_auth_code_parameter()
    {
        // Seed Payment (Earning)
        Payment::create([
            'prahari_id' => $this->prahari->id,
            'amount_paid' => 300.00,
            'status' => 'Approved',
            'date' => now()->subDay(),
        ]);

        // Test getTransactions with auth_code query parameter (GET)
        $responseTrans = $this->getJson("/api/getTransactions?auth_code={$this->token}");
        $responseTrans->assertStatus(200)
            ->assertJsonCount(1, 'transactions');

        $this->assertEquals(300.00, $responseTrans->json('transactions.0.amount'));

        // Test getStats with auth_code in POST body (POST)
        $responseStats = $this->postJson('/api/getStats', [
            'auth_code' => $this->token
        ]);
        $responseStats->assertStatus(200);
        $this->assertEquals(300.00, $responseStats->json('data.stats.wallet_balance'));
    }

    /** @test */
    public function user_can_get_cases_and_categories_using_auth_code_parameter()
    {
        // Seed category
        $category = Category::create([
            'type' => 'Red Light Jump',
            'amount' => 1000
        ]);

        // Seed Cases
        Cases::create([
            'case_uid' => 'CASE2222',
            'prahari_id' => $this->prahari->id,
            'category_id' => $category->id,
            'vehicle_number' => 'DL-3C-1234',
            'location' => 'Intersection A',
            'status' => 'Open',
            'approval_status' => 'Pending',
            'violation_datetime' => now(),
            'evidence_file' => 'pending.jpg',
        ]);

        // Test getCases using auth_code parameter
        $responseCases = $this->postJson('/api/cases', [
            'auth_code' => $this->token
        ]);
        $responseCases->assertStatus(200)
            ->assertJsonCount(1, 'cases');

        // Test getCategories using auth_code parameter
        $responseCats = $this->getJson("/api/categories?auth_code={$this->token}");
        $responseCats->assertStatus(200)
            ->assertJsonCount(1, 'categories');
    }

    /** @test */
    public function user_can_report_case_successfully_using_auth_code_parameter()
    {
        $category = Category::create([
            'type' => 'Wrong Side Driving',
            'amount' => 1500
        ]);

        $payload = [
            'auth_code' => $this->token,
            'category_id' => $category->id,
            'vehicle_number' => 'MH-12-PQ-9876',
            'location' => 'Main Street',
            'violation_datetime' => '2026-05-25 12:00:00',
            'evidence_file' => \Illuminate\Http\UploadedFile::fake()->create('evidence.jpg', 100),
        ];

        $response = $this->postJson('/api/cases/store', $payload);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Case created successfully',
            ]);

        $this->assertDatabaseHas('cases', [
            'prahari_id' => $this->prahari->id,
            'vehicle_number' => 'MH-12-PQ-9876',
        ]);
    }

    /** @test */
    public function user_withdrawal_request_validations_and_balance_checks()
    {
        // Request withdrawal when balance is 0
        $response = $this->postJson('/api/withdrawals/request', [
            'auth_code' => $this->token,
            'amount' => 100
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment([
                'status' => false,
            ]);

        // Seed approved Payment of 500
        Payment::create([
            'prahari_id' => $this->prahari->id,
            'amount_paid' => 500.00,
            'status' => 'Approved',
            'date' => now(),
        ]);

        // Request 600 (insufficient)
        $response = $this->postJson('/api/withdrawals/request', [
            'auth_code' => $this->token,
            'amount' => 600
        ]);

        $response->assertStatus(422);

        // Request 150 (success)
        $response = $this->postJson('/api/withdrawals/request', [
            'auth_code' => $this->token,
            'amount' => 150,
            'bank_account' => '123456789'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Withdrawal request submitted successfully'
            ]);

        $this->assertDatabaseHas('withdrawals', [
            'prahari_id' => $this->prahari->id,
            'amount' => 150.00,
            'bank_account' => '123456789',
        ]);
    }

    /** @test */
    public function user_can_get_profile_and_user_details_using_auth_code_parameter()
    {
        // Test /profile (GET)
        $responseProfileGet = $this->getJson("/api/profile?auth_code={$this->token}");
        $responseProfileGet->assertStatus(200)
            ->assertJson([
                'status' => true,
                'prahari' => [
                    'id' => $this->prahari->id,
                    'name' => $this->prahari->name,
                ]
            ]);

        // Test /user (POST)
        $responseUserPost = $this->postJson('/api/user', [
            'auth_code' => $this->token
        ]);
        $responseUserPost->assertStatus(200)
            ->assertJson([
                'status' => true,
                'prahari' => [
                    'id' => $this->prahari->id,
                    'name' => $this->prahari->name,
                ]
            ]);
    }

    /** @test */
    public function user_can_get_history_using_auth_code_parameter()
    {
        // Seed category
        $category = Category::create([
            'type' => 'Speeding',
            'amount' => 500
        ]);

        // Seed Cases
        Cases::create([
            'case_uid' => 'CASE3333',
            'prahari_id' => $this->prahari->id,
            'category_id' => $category->id,
            'vehicle_number' => 'MH-02-AB-1234',
            'location' => 'Highway 2',
            'status' => 'Open',
            'approval_status' => 'Pending',
            'violation_datetime' => now(),
            'evidence_file' => 'pending.jpg',
        ]);

        // Test /history (GET)
        $responseHistory = $this->getJson("/api/history?auth_code={$this->token}");
        $responseHistory->assertStatus(200)
            ->assertJsonCount(1, 'cases')
            ->assertJsonFragment([
                'vehicle_number' => 'MH-02-AB-1234'
            ]);
    }

    /** @test */
    public function user_can_register_with_ifsc_code()
    {
        $payload = [
            'name' => 'New User',
            'mobile' => '9999999999',
            'adhaar_number' => '999999999999',
            'bank_account_number' => '9999999999999',
            'ifsc_code' => 'TEST0123456',
        ];

        $response = $this->postJson('/api/auth/register', $payload);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Registration successful. Please verify OTP.'
            ]);

        $this->assertDatabaseHas('praharis', [
            'mobile' => '9999999999',
            'ifsc_code' => 'TEST0123456',
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_delete_cases()
    {
        $this->postJson('/api/cases/delete', ['id' => 1])->assertStatus(401);
    }

    /** @test */
    public function user_can_delete_own_pending_case_using_id()
    {
        $category = Category::create([
            'type' => 'Speeding',
            'amount' => 500
        ]);

        $case = Cases::create([
            'case_uid' => 'CASE_DEL_1',
            'prahari_id' => $this->prahari->id,
            'category_id' => $category->id,
            'vehicle_number' => 'AB-12-CD-3456',
            'location' => 'Highway 1',
            'status' => 'Open',
            'approval_status' => 'Pending',
            'violation_datetime' => now(),
            'evidence_file' => 'pending.jpg',
        ]);

        $response = $this->postJson('/api/cases/delete', [
            'auth_code' => $this->token,
            'id' => $case->id,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Case deleted successfully',
            ]);

        $this->assertDatabaseMissing('cases', ['id' => $case->id]);
    }

    /** @test */
    public function user_can_delete_own_pending_case_using_case_uid()
    {
        $category = Category::create([
            'type' => 'Speeding',
            'amount' => 500
        ]);

        $case = Cases::create([
            'case_uid' => 'CASE_DEL_2',
            'prahari_id' => $this->prahari->id,
            'category_id' => $category->id,
            'vehicle_number' => 'AB-12-CD-3456',
            'location' => 'Highway 1',
            'status' => 'Open',
            'approval_status' => 'Pending',
            'violation_datetime' => now(),
            'evidence_file' => 'pending.jpg',
        ]);

        $response = $this->postJson('/api/cases/delete', [
            'auth_code' => $this->token,
            'case_uid' => $case->case_uid,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Case deleted successfully',
            ]);

        $this->assertDatabaseMissing('cases', ['id' => $case->id]);
    }

    /** @test */
    public function user_cannot_delete_non_pending_case()
    {
        $category = Category::create([
            'type' => 'Speeding',
            'amount' => 500
        ]);

        $case = Cases::create([
            'case_uid' => 'CASE_DEL_3',
            'prahari_id' => $this->prahari->id,
            'category_id' => $category->id,
            'vehicle_number' => 'AB-12-CD-3456',
            'location' => 'Highway 1',
            'status' => 'Closed',
            'approval_status' => 'Approved',
            'violation_datetime' => now(),
            'evidence_file' => 'pending.jpg',
        ]);

        $response = $this->postJson('/api/cases/delete', [
            'auth_code' => $this->token,
            'id' => $case->id,
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'status' => false,
                'message' => 'Only pending cases can be deleted',
            ]);

        $this->assertDatabaseHas('cases', ['id' => $case->id]);
    }

    /** @test */
    public function user_cannot_delete_other_users_case()
    {
        $otherPrahari = Prahari::create([
            'prahari_uid' => 'PRH999999',
            'name' => 'Jane Doe',
            'mobile' => '9999999991',
            'adhaar_number' => '999999999991',
            'bank_account_number' => '9999999999991',
            'ifsc_code' => 'SBIN0001234',
            'adhaar_status' => 'Verified',
            'status' => 'Active',
        ]);

        $category = Category::create([
            'type' => 'Speeding',
            'amount' => 500
        ]);

        $case = Cases::create([
            'case_uid' => 'CASE_DEL_4',
            'prahari_id' => $otherPrahari->id,
            'category_id' => $category->id,
            'vehicle_number' => 'AB-12-CD-3456',
            'location' => 'Highway 1',
            'status' => 'Open',
            'approval_status' => 'Pending',
            'violation_datetime' => now(),
            'evidence_file' => 'pending.jpg',
        ]);

        $response = $this->postJson('/api/cases/delete', [
            'auth_code' => $this->token,
            'id' => $case->id,
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'status' => false,
                'message' => 'Case not found or unauthorized',
            ]);

        $this->assertDatabaseHas('cases', ['id' => $case->id]);
    }
}

