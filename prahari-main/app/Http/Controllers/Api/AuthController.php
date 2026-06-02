<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prahari;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:praharis,mobile',
            'adhaar_number' => 'required|digits:12|unique:praharis,adhaar_number',
            'bank_account_number' => 'required|unique:praharis,bank_account_number',
            'ifsc_code' => 'required|string|size:11',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $prahari = Prahari::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'adhaar_number' => $request->adhaar_number,
            'bank_account_number' => $request->bank_account_number,
            'ifsc_code' => $request->ifsc_code,
            'prahari_uid' => 'PRH' . rand(100000, 999999),
            'adhaar_status' => 'Unverified',
            'status' => 'Inactive',
        ]);

        $connectionId = Str::random(40);
        Cache::put('conn_' . $connectionId, $request->mobile, 600);

        return response()->json([
            'status' => true,
            'success' => true,
            'connection_id' => $connectionId,
            'data' => $connectionId,
            'message' => 'Registration successful. Please verify OTP.'
        ]);
    }

    public function getConnectionId(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prahari_api_key' => 'required',
            'mobile' => 'required|digits:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        if ($request->prahari_api_key !== env('PRAHARI_API_KEY')) {
            return response()->json(['status' => false, 'message' => 'Invalid API Key'], 401);
        }

        $prahari = Prahari::where('mobile', $request->mobile)->first();

        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Prahari not registered'], 404);
        }

        $connectionId = Str::random(40);
        
        // Store mobile against connection ID for 10 minutes
        Cache::put('conn_' . $connectionId, $request->mobile, 600);

        return response()->json([
            'status' => true,
            'success' => true,
            'connection_id' => $connectionId,
            'data' => $connectionId,
            'message' => 'Connection ID generated successfully'
        ]);
    }

    public function requestOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection_id' => 'required',
            'mobile' => 'required|digits:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $cachedMobile = Cache::get('conn_' . $request->connection_id);

        if (!$cachedMobile || $cachedMobile !== $request->mobile) {
            return response()->json(['status' => false, 'message' => 'Invalid connection or mobile mismatch'], 401);
        }

        $otp = rand(100000, 999999);
        
        
        $this->smsService->sendSmsOtp($request->mobile, $otp);

        
        Cache::put('otp_' . $request->connection_id, $otp, 300);

        $response = [
            'status' => true,
            'success' => true,
            'message' => 'OTP sent successfully to ' . $request->mobile,
        ];

        // Expose the OTP in the response ONLY in debug mode so it can be
        // tested via Postman without waiting on live SMS delivery.
        if (config('app.debug')) {
            $response['data'] = (int) $otp;
        }

        return response()->json($response);
    }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'connection_id' => 'required',
            'otp' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $cachedOtp = Cache::get('otp_' . $request->connection_id);
        $mobile = Cache::get('conn_' . $request->connection_id);

        if (!$cachedOtp || $cachedOtp != $request->otp) {
            return response()->json(['status' => false, 'message' => 'Invalid or expired OTP'], 401);
        }

        $prahari = Prahari::where('mobile', $mobile)->first();

        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'Prahari not found'], 404);
        }

        // Mark as Active and Aadhaar as Verified upon successful OTP verification
        $prahari->status = 'Active';
        $prahari->adhaar_status = 'Verified';
        $prahari->save();

        // Clean up cache
        Cache::forget('otp_' . $request->connection_id);
        Cache::forget('conn_' . $request->connection_id);

        // Generate Sanctum token
        $token = $prahari->createToken('prahari_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'success' => true,
            'auth_code' => $token,
            'data' => $token,
            'prahari' => $prahari,
            'message' => 'Verification successful'
        ]);
    }

    public function getUserByToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prahari_api_key' => 'required',
            'auth_code' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        if ($request->prahari_api_key !== env('PRAHARI_API_KEY')) {
            return response()->json(['status' => false, 'message' => 'Invalid API Key'], 401);
        }

        $token = \Laravel\Sanctum\PersonalAccessToken::findToken($request->auth_code);

        if (!$token) {
            return response()->json(['status' => false, 'message' => 'Invalid or expired auth code'], 401);
        }

        $prahari = $token->tokenable;

        if (!$prahari) {
            return response()->json(['status' => false, 'message' => 'User not found for this token'], 401);
        }

        return response()->json([
            'status' => true,
            'user_id' => $prahari->id,
            'prahari' => $prahari,
            'message' => 'User found'
        ]);
    }
}
