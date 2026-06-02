<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function login(Request $request)
    {
        return view('auth.login');
    }
    public function register(Request $request)
    {
        return view('auth.register');
    }
    public function registerStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'mobile' => 'required|string|max:20',
            'password' => 'required|min:8|max:20|confirmed',
        ]);

        // Hold the registration as "pending" until the SMS OTP is verified.
        // Password is stored pre-hashed so no plaintext lives in the cache.
        $token = Str::random(40);
        $otp = rand(100000, 999999);

        Cache::put('reg_otp_' . $token, [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'password' => Hash::make($validated['password']),
            'otp' => (string) $otp,
            'attempts' => 0,
        ], now()->addMinutes(10));

        $request->session()->put('pending_registration', $token);

        $this->smsService->sendSmsOtp($validated['mobile'], $otp);

        return $this->otpRedirect('We have sent a 6-digit OTP to your mobile number.', $otp);
    }

    public function registerOtp(Request $request)
    {
        $pending = $this->pendingRegistration($request);
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Your registration session has expired. Please register again.']);
        }

        return view('auth.register-otp', ['mobile' => $pending['mobile']]);
    }

    public function registerOtpVerify(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $token = $request->session()->get('pending_registration');
        $pending = $this->pendingRegistration($request);
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Your registration session has expired. Please register again.']);
        }

        if (($pending['attempts'] ?? 0) >= 5) {
            $this->clearPendingRegistration($request, $token);
            return redirect()->route('register')
                ->withErrors(['email' => 'Too many incorrect attempts. Please register again.']);
        }

        if (!hash_equals($pending['otp'], (string) $request->otp)) {
            $pending['attempts'] = ($pending['attempts'] ?? 0) + 1;
            Cache::put('reg_otp_' . $token, $pending, now()->addMinutes(10));
            return back()->withErrors(['otp' => 'The OTP you entered is incorrect.']);
        }

        // Guard against the email being taken while the OTP was outstanding.
        if (User::where('email', $pending['email'])->exists()) {
            $this->clearPendingRegistration($request, $token);
            return redirect()->route('register')
                ->withErrors(['email' => 'This email is already registered. Please sign in.']);
        }

        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'phone' => $pending['mobile'],
            'password' => $pending['password'], // already hashed; cast skips re-hashing
            'role' => 'user',
        ]);

        $this->clearPendingRegistration($request, $token);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Registration successful!');
    }

    public function registerOtpResend(Request $request)
    {
        $token = $request->session()->get('pending_registration');
        $pending = $this->pendingRegistration($request);
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Your registration session has expired. Please register again.']);
        }

        $otp = rand(100000, 999999);
        $pending['otp'] = (string) $otp;
        $pending['attempts'] = 0;
        Cache::put('reg_otp_' . $token, $pending, now()->addMinutes(10));

        $this->smsService->sendSmsOtp($pending['mobile'], $otp);

        return $this->otpRedirect('A new OTP has been sent to your mobile number.', $otp);
    }

    private function pendingRegistration(Request $request)
    {
        $token = $request->session()->get('pending_registration');
        if (!$token) {
            return null;
        }

        return Cache::get('reg_otp_' . $token);
    }

    private function clearPendingRegistration(Request $request, $token)
    {
        if ($token) {
            Cache::forget('reg_otp_' . $token);
        }
        $request->session()->forget('pending_registration');
    }

    private function otpRedirect($status, $otp)
    {
        $redirect = redirect()->route('register.otp')->with('status', $status);

        // Surface the OTP on the page only in debug so it can be tested without live SMS.
        if (config('app.debug')) {
            $redirect->with('dev_otp', $otp);
        }

        return $redirect;
    }
    public function loginCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|max:20',
            'remember_me' => 'nullable|boolean',
        ]);
        $cred = [
            'email' => $request->email,
            'password' => $request->password,
        ];
        $remember_me = $request->remember_me ? true : false;
        if (Auth::attempt($cred, $remember_me)) {
            $request->session()->regenerate();

            return redirect()->route('dashboard')
                ->with('success', 'Login successful!');
        }
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->withInput();
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->regenerate();
        return redirect()->route('login');
    }
}
