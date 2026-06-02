<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cases;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PrahariApiController extends Controller
{
    /**
     * Resolve Prahari user using auth_code from Bearer header or request parameter.
     */
    private function getPrahari(Request $request)
    {
        $authCode = null;

        // Check Authorization header
        $header = $request->header('Authorization');
        if ($header && str_starts_with($header, 'Bearer ')) {
            $authCode = substr($header, 7);
        }

        // Fallback to request parameter
        if (!$authCode) {
            $authCode = $request->input('auth_code');
        }

        if (!$authCode) {
            return null;
        }

        $token = \Laravel\Sanctum\PersonalAccessToken::findToken($authCode);
        return $token ? $token->tokenable : null;
    }

    /**
     * Get dashboard statistics for the authenticated Prahari.
     */
    public function getStats(Request $request)
    {
        $prahari = $this->getPrahari($request);
        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Invalid or missing auth code'], 401);
        }

        // Cases stats
        $totalCases = Cases::where('prahari_id', $prahari->id)->count();
        $approvedCases = Cases::where('prahari_id', $prahari->id)->where('approval_status', 'Approved')->count();
        $pendingCases = Cases::where('prahari_id', $prahari->id)->where('approval_status', 'Pending')->count();
        $rejectedCases = Cases::where('prahari_id', $prahari->id)->where('approval_status', 'Rejected')->count();

        // Earnings (from approved payments)
        $totalEarned = Payment::where('prahari_id', $prahari->id)
            ->where('status', 'Approved')
            ->sum('amount_paid');

        // Withdrawals
        $totalWithdrawn = Withdrawal::where('prahari_id', $prahari->id)
            ->where('status', 'Approved')
            ->sum('amount');

        $pendingWithdrawals = Withdrawal::where('prahari_id', $prahari->id)
            ->where('status', 'Pending')
            ->sum('amount');

        // Current wallet balance
        $walletBalance = $totalEarned - $totalWithdrawn;

        // Fetch transactions to include in stats as requested by "make the get stats get transactions"
        $payments = Payment::where('prahari_id', $prahari->id)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'type' => 'Payment',
                'amount' => $item->amount_paid,
                'status' => $item->status,
                'date' => $item->date ? Carbon::parse($item->date)->format('Y-m-d H:i:s') : $item->created_at->format('Y-m-d H:i:s'),
                'created_at' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $withdrawals = Withdrawal::where('prahari_id', $prahari->id)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'type' => 'Withdrawal',
                'amount' => $item->amount,
                'status' => $item->status,
                'date' => $item->date ? Carbon::parse($item->date)->format('Y-m-d H:i:s') : $item->created_at->format('Y-m-d H:i:s'),
                'request_id' => $item->request_id,
                'bank_account' => $item->bank_account,
                'created_at' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $transactions = $payments->concat($withdrawals)
            ->sortByDesc(function ($item) {
                return $item['date'];
            })
            ->values()
            ->all();

        return response()->json([
            'status' => true,
            'data' => [
                'stats' => [
                    'total_cases' => $totalCases,
                    'approved_cases' => $approvedCases,
                    'pending_cases' => $pendingCases,
                    'rejected_cases' => $rejectedCases,
                    'total_earned' => (float) $totalEarned,
                    'total_withdrawn' => (float) $totalWithdrawn,
                    'pending_withdrawals' => (float) $pendingWithdrawals,
                    'wallet_balance' => (float) $walletBalance,
                ],
                'transactions' => $transactions,
            ],
            'message' => 'Stats and transactions retrieved successfully'
        ]);
    }

    /**
     * Get transaction history (payments and withdrawals) for the authenticated Prahari.
     */
    public function getTransactions(Request $request)
    {
        $prahari = $this->getPrahari($request);
        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Invalid or missing auth code'], 401);
        }

        $payments = Payment::where('prahari_id', $prahari->id)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'type' => 'Payment',
                'amount' => $item->amount_paid,
                'status' => $item->status,
                'date' => $item->date ? Carbon::parse($item->date)->format('Y-m-d H:i:s') : $item->created_at->format('Y-m-d H:i:s'),
                'created_at' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $withdrawals = Withdrawal::where('prahari_id', $prahari->id)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'type' => 'Withdrawal',
                'amount' => $item->amount,
                'status' => $item->status,
                'date' => $item->date ? Carbon::parse($item->date)->format('Y-m-d H:i:s') : $item->created_at->format('Y-m-d H:i:s'),
                'request_id' => $item->request_id,
                'bank_account' => $item->bank_account,
                'created_at' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $transactions = $payments->concat($withdrawals)
            ->sortByDesc(function ($item) {
                return $item['date'];
            })
            ->values()
            ->all();

        return response()->json([
            'status' => true,
            'transactions' => $transactions,
            'message' => 'Transactions retrieved successfully'
        ]);
    }

    /**
     * Get cases reported by the authenticated Prahari.
     */
    public function getCases(Request $request)
    {
        $prahari = $this->getPrahari($request);
        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Invalid or missing auth code'], 401);
        }

        $cases = Cases::with('category')
            ->where('prahari_id', $prahari->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'cases' => $cases,
            'message' => 'Cases retrieved successfully'
        ]);
    }

    /**
     * Report a new case / traffic violation.
     */
    public function storeCase(Request $request)
    {
        $prahari = $this->getPrahari($request);
        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Invalid or missing auth code'], 401);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'vehicle_number' => 'required|string',
            'location' => 'required|string',
            'violation_datetime' => 'required|date',
            'evidence_file' => 'required|file|mimes:jpeg,png,jpg,mp4,mov,avi|max:20480'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        $data = [
            'case_uid' => 'CASE' . rand(1000, 9999),
            'prahari_id' => $prahari->id,
            'category_id' => $request->category_id,
            'vehicle_number' => $request->vehicle_number,
            'location' => $request->location,
            'status' => 'Open',
            'violation_datetime' => $request->violation_datetime,
            'evidence_file' => 'pending.jpg',
        ];

        if ($request->hasFile('evidence_file')) {
            $path = $request->file('evidence_file')->store('evidences', 'public');
            $data['evidence_file'] = $path;
        }

        $case = Cases::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Case created successfully',
            'case' => $case->load('category')
        ]);
    }

    /**
     * Get categories list for selection.
     */
    public function getCategories(Request $request)
    {
        $prahari = $this->getPrahari($request);
        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Invalid or missing auth code'], 401);
        }

        $categories = Category::all();

        return response()->json([
            'status' => true,
            'categories' => $categories,
            'message' => 'Categories retrieved successfully'
        ]);
    }

    /**
     * Request a withdrawal.
     */
    public function requestWithdrawal(Request $request)
    {
        $prahari = $this->getPrahari($request);
        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Invalid or missing auth code'], 401);
        }

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'bank_account' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        // Calculate available balance
        $totalEarned = Payment::where('prahari_id', $prahari->id)
            ->where('status', 'Approved')
            ->sum('amount_paid');

        $totalWithdrawn = Withdrawal::where('prahari_id', $prahari->id)
            ->where('status', 'Approved')
            ->sum('amount');

        $pendingWithdrawals = Withdrawal::where('prahari_id', $prahari->id)
            ->where('status', 'Pending')
            ->sum('amount');

        $availableBalance = $totalEarned - $totalWithdrawn - $pendingWithdrawals;

        if ($request->amount > $availableBalance) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient balance. Available balance is: ' . $availableBalance
            ], 422);
        }

        $withdrawal = Withdrawal::create([
            'request_id' => 'WD' . rand(1000, 9999),
            'prahari_id' => $prahari->id,
            'amount' => $request->amount,
            'bank_account' => $request->bank_account ?? $prahari->bank_account_number,
            'status' => 'Pending',
            'date' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Withdrawal request submitted successfully',
            'withdrawal' => $withdrawal
        ]);
    }

    /**
     * Get user profile details.
     */
    public function getProfile(Request $request)
    {
        $prahari = $this->getPrahari($request);
        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Invalid or missing auth code'], 401);
        }

        return response()->json([
            'status' => true,
            'prahari' => $prahari,
            'message' => 'Profile retrieved successfully'
        ]);
    }

    /**
     * Delete a case reported by the authenticated Prahari.
     */
    public function deleteCase(Request $request)
    {
        $prahari = $this->getPrahari($request);
        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Invalid or missing auth code'], 401);
        }

        $validator = Validator::make($request->all(), [
            'id' => 'required_without:case_uid|exists:cases,id',
            'case_uid' => 'required_without:id|exists:cases,case_uid',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        $case = null;
        if ($request->has('id') && $request->id !== null) {
            $case = Cases::where('id', $request->id)->where('prahari_id', $prahari->id)->first();
        } elseif ($request->has('case_uid') && $request->case_uid !== null) {
            $case = Cases::where('case_uid', $request->case_uid)->where('prahari_id', $prahari->id)->first();
        }

        if (!$case) {
            return response()->json(['status' => false, 'message' => 'Case not found or unauthorized'], 404);
        }

        // Only pending cases can be deleted
        if ($case->approval_status !== 'Pending') {
            return response()->json(['status' => false, 'message' => 'Only pending cases can be deleted'], 400);
        }

        $case->delete();

        return response()->json([
            'status' => true,
            'message' => 'Case deleted successfully'
        ]);
    }
}

