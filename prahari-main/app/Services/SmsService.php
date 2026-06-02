<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function sendSmsOtp($mobile, $otp)
    {
        // Sanitize inputs
        $formattedPhone = '91' . preg_replace('/\D/', '', $mobile);

        // Build URL safely
        $baseUrl = config('services.sms.api_url');
        $url = sprintf(
            '%s/%s/%s',
            rtrim($baseUrl, '/'),
            $formattedPhone,
            $otp
        );

        try {
            Log::info('SMS API Request', ['url' => $url]);
            
            $response = Http::timeout(5)
                ->retry(2, 100)
                ->get($url);

            Log::info('SMS API Response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            // Log API failure
            Log::error('SMS API failed', [
                'url' => $url,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            // Log unexpected errors
            Log::error('SMS sending exception', [
                'message' => $e->getMessage(),
                'url' => $url,
            ]);

            return false;
        }
    }
}
