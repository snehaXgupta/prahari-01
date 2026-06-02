<?php

// Temporary auto-cleanup for UTF-8 BOM characters across multiple directories
try {
    $dirs = [
        base_path('resources/views'),
        base_path('routes'),
        base_path('app'),
        base_path('config'),
        base_path('public'),
    ];
    $cleaned = [];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) continue;
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
        foreach ($iterator as $file) {
            if ($file->isFile() && in_array($file->getExtension(), ['php', 'js', 'css'])) {
                $filePath = $file->getRealPath();
                $content = @file_get_contents($filePath);
                if ($content !== false && strpos($content, "\xEF\xBB\xBF") === 0) {
                    @file_put_contents($filePath, substr($content, 3));
                    $cleaned[] = $filePath;
                }
            }
        }
    }
    if (!empty($cleaned)) {
        @file_put_contents(storage_path('logs/bom_debug.log'), implode("\n", $cleaned));
    }
} catch (\Exception $e) {}

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PrahariController;
use App\Http\Controllers\CasesController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChallanController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'login'])->name('login'); 
Route::get('/loginCode', [AuthController::class, 'loginCode'])->name('loginCode');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerStore'])->name('register.store');
Route::get('/register/otp', [AuthController::class, 'registerOtp'])->name('register.otp');
Route::post('/register/otp', [AuthController::class, 'registerOtpVerify'])->name('register.otp.verify');
Route::post('/register/otp/resend', [AuthController::class, 'registerOtpResend'])->name('register.otp.resend');

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    // PRAHARIS
    Route::get('/praharis', [PrahariController::class, 'praharis'])->name('praharis');
    Route::post('/praharis/store', [PrahariController::class, 'store'])->name('praharis.store');
    Route::get('/praharis/edit/{id}', [PrahariController::class, 'edit'])->name('praharis.edit');
    Route::put('/praharis/update/{id}', [PrahariController::class, 'update'])->name('praharis.update');
    Route::delete('/praharis/delete/{id}', [PrahariController::class, 'delete'])->name('praharis.delete');
    Route::get('/praharis/activity/{id}', [PrahariController::class, 'getActivity'])->name('praharis.activity');
    Route::get('/prahari-activity-{id}', [PrahariController::class, 'activityView'])->name('praharis.activity_view');
    Route::post('/praharis/import', [PrahariController::class, 'import'])->name('praharis.import');



    // CASES
    Route::get('/cases', [CasesController::class, 'cases'])->name('cases');

    Route::get('/cases-data', [CasesController::class, 'getCases'])->name('cases.data');
    Route::post('/cases/store', [CasesController::class, 'store'])->name('cases.store');
    Route::get('/cases/{id}/edit', [CasesController::class, 'edit'])->name('cases.edit');
    Route::put('/cases/{id}', [CasesController::class, 'update'])->name('cases.update');
    Route::delete('/cases/{id}', [CasesController::class, 'delete'])->name('cases.delete');
    Route::post('/cases/{id}/approve', [CasesController::class, 'approve'])->name('cases.approve');
    Route::post('/cases/import', [CasesController::class, 'import'])->name('cases.import');

    // CATEGORIES

    Route::get('/categories', [CategoryController::class, 'categories'])->name('categories');
    
    Route::get('/categories-data', [CategoryController::class, 'getCategories'])->name('categories.data');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::post('/categories/import', [CategoryController::class, 'import'])->name('categories.import');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'delete'])->name('categories.delete');

    // CHALLANS
    Route::get('/challans', [ChallanController::class, 'challans'])->name('challans');
    
    Route::get('/challans-data', [ChallanController::class, 'getChallans'])->name('challans.data');
    
    Route::post('/challans/store', [ChallanController::class, 'store'])->name('challans.store');
    Route::get('/challans/{id}/edit', [ChallanController::class, 'edit'])->name('challans.edit');
    Route::put('/challans/{id}', [ChallanController::class, 'update'])->name('challans.update');
    Route::delete('/challans/{id}', [ChallanController::class, 'delete'])->name('challans.delete');
    Route::post('/challans/import', [ChallanController::class, 'import'])->name('challans.import');

    // PAYMENTS
    Route::get('/payments', [PaymentController::class, 'payment'])->name('payments');
    Route::get('/payments-data', [PaymentController::class, 'getPayments'])->name('payments.data');
    Route::get('/transactions-data', [PaymentController::class, 'getTransactions'])->name('transactions.data');
    Route::post('/payments/store', [PaymentController::class, 'store'])->name('payments.store');
    Route::post('/payments/import', [PaymentController::class, 'import'])->name('payments.import');
    Route::get('/payments/{id}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{id}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{id}', [PaymentController::class, 'delete'])->name('payments.delete');
    // WITHDRAWALS

    
   
    Route::get('/withdrawals-data', [PaymentController::class, 'getWithdrawals'])->name('withdrawals.data');

    Route::post('/withdrawals/store', [PaymentController::class, 'storeWithdrawal'])->name('withdrawals.store');
    Route::post('/withdrawals/import', [PaymentController::class, 'importWithdrawal'])->name('withdrawals.import');
    Route::get('/withdrawals/{id}/edit', [PaymentController::class, 'editWithdrawal'])->name('withdrawals.edit');
    Route::put('/withdrawals/{id}', [PaymentController::class, 'updateWithdrawal'])->name('withdrawals.update');
    Route::delete('/withdrawals/{id}', [PaymentController::class, 'deleteWithdrawal'])->name('withdrawals.delete');

    // REPORTS
    
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');

    // ADMINS
    Route::get('/admins', [\App\Http\Controllers\AdminController::class, 'index'])->name('admins.index');
    Route::get('/admins-data', [\App\Http\Controllers\AdminController::class, 'getAdmins'])->name('admins.data');
    Route::post('/admins/store', [\App\Http\Controllers\AdminController::class, 'store'])->name('admins.store');
    Route::get('/admins/{id}/edit', [\App\Http\Controllers\AdminController::class, 'edit'])->name('admins.edit');
    Route::put('/admins/{id}', [\App\Http\Controllers\AdminController::class, 'update'])->name('admins.update');
    Route::delete('/admins/{id}', [\App\Http\Controllers\AdminController::class, 'delete'])->name('admins.delete');

    // SETTINGS
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/save-all', [\App\Http\Controllers\SettingController::class, 'saveAll'])->name('settings.save_all');

    // STATUS UPDATES
    Route::post('/praharis/{id}/status', [PrahariController::class, 'updateStatus'])->name('praharis.update_status');
    Route::post('/praharis/{id}/adhaar-status', [PrahariController::class, 'updateAdhaarStatus'])->name('praharis.update_adhaar_status');
    Route::post('/cases/{id}/status', [CasesController::class, 'updateStatus'])->name('cases.update_status');
    Route::post('/challans/{id}/status', [ChallanController::class, 'updateStatus'])->name('challans.update_status');
    Route::post('/payments/{id}/status', [PaymentController::class, 'updateStatus'])->name('payments.update_status');
    Route::post('/withdrawals/{id}/status', [PaymentController::class, 'updateWithdrawalStatus'])->name('withdrawals.update_status');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard')->middleware('auth');