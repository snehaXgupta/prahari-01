<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/getConnectionId', [AuthController::class, 'getConnectionId']);
    Route::post('/requestOtp', [AuthController::class, 'requestOtp']);
    Route::post('/verifyOtp', [AuthController::class, 'verifyOtp']);
    Route::post('/getUserByToken', [AuthController::class, 'getUserByToken']);
});

// Backward-compatible aliases without the /auth prefix (legacy Postman collection)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/getConnectionId', [AuthController::class, 'getConnectionId']);
Route::post('/requestOtp', [AuthController::class, 'requestOtp']);
Route::post('/verifyOtp', [AuthController::class, 'verifyOtp']);
Route::post('/getUserByToken', [AuthController::class, 'getUserByToken']);

use App\Http\Controllers\Api\PrahariApiController;

// Authenticated Prahari routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user-sanctum', function (Request $request) {
        return $request->user();
    });
});


Route::match(['get', 'post'], '/user', [PrahariApiController::class, 'getProfile']);
Route::match(['get', 'post'], '/profile', [PrahariApiController::class, 'getProfile']);

Route::match(['get', 'post'], '/getStats', [PrahariApiController::class, 'getStats']);
Route::match(['get', 'post'], '/getTransactions', [PrahariApiController::class, 'getTransactions']);

Route::match(['get', 'post'], '/history', [PrahariApiController::class, 'getCases']);
Route::match(['get', 'post'], '/cases', [PrahariApiController::class, 'getCases']);
Route::match(['get', 'post'], '/cases/store', [PrahariApiController::class, 'storeCase']);
Route::match(['get', 'post'], '/cases/delete', [PrahariApiController::class, 'deleteCase']);
Route::match(['get', 'post'], '/categories', [PrahariApiController::class, 'getCategories']);
Route::match(['get', 'post'], '/withdrawals/request', [PrahariApiController::class, 'requestWithdrawal']);



