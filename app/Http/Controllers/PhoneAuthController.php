<?php

namespace App\Http\Controllers;

use App\Models\OtpVerification;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Cookie;

class PhoneAuthController extends Controller
{
    /**
     * Show the phone-only login form.
     */
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->intended(route('learning-resources'));
        }

        $countries = config('waec_countries');
        $remembered = $this->rememberedPhone($request);

        return view('auth.phone-login', compact('countries', 'remembered'));
    }

    /**
     * Sign a returning student in with only their phone number.
     *
     * Registration happens once. After that the verified phone number is
     * linked to the account, so no OTP is needed to log in again.
     */
    public function login(Request $request)
    {
        $request->validate([
            'dial_code' => 'required|string',
            'phone' => 'required|string|min:7|max:15',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        $phone = ltrim($phone, '0');

        $user = User::where('dial_code', $request->dial_code)
            ->whereNotNull('phone_verified_at')
            ->get()
            ->first(function (User $candidate) use ($phone) {
                $stored = preg_replace('/[^0-9]/', '', (string) $candidate->phone);

                return ltrim($stored, '0') === $phone;
            });

        if (! $user) {
            return redirect()
                ->route('phone.register')
                ->withInput($request->only('dial_code', 'phone'))
                ->withErrors([
                    'phone' => 'We could not find a registered account for that number. '
                        .'Create your free account once, then log in with the same number.',
                ]);
        }

        if ($user->role === 'admin') {
            return back()
                ->withInput()
                ->withErrors([
                    'phone' => 'Staff accounts sign in with email at /staff/login.',
                ]);
        }

        Auth::login($user, $request->boolean('remember'));

        $user->forceFill(['last_login_at' => now()])->save();

        $request->session()->regenerate();

        return redirect()->intended(route('learning-resources'))
            ->with('status', 'Welcome back, '.$user->name.'!')
            ->withCookie($this->rememberPhoneCookie(
                $request->dial_code,
                $request->phone,
                $request->country_code ?? null
            ));
    }

    public function showRegister(Request $request)
    {
        if (Auth::check() && Auth::user()->phone_verified_at) {
            return redirect()->intended(route('learning-resources'));
        }

        $countries = config('waec_countries');
        $source = $request->get('source', 'direct');

        return view('auth.phone-register', compact('countries', 'source'));
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'country_code' => 'required|string',
            'dial_code' => 'required|string',
            'phone' => 'required|string|min:7|max:15',
            'name' => 'required|string|max:255',
            'role' => 'required|in:student,teacher',
            'school_name' => 'nullable|string|max:255',
            'terms' => 'accepted',
        ]);

        $countries = config('waec_countries');
        $validCountry = collect($countries)->firstWhere('code', $request->country_code);

        if (! $validCountry || $validCountry['dial_code'] !== $request->dial_code) {
            return back()->withErrors(['phone' => 'Please select a valid WAEC member country.']);
        }

        $fullPhone = $this->normalisePhone($request->dial_code, $request->phone);

        // Check if user already exists with this phone
        $existingUser = User::where('phone', $request->phone)
            ->where('dial_code', $request->dial_code)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | REGISTRATION HAPPENS ONCE
        |--------------------------------------------------------------------------
        |
        | A verified number already has an account. Send the student to the
        | phone login instead of asking for another OTP.
        |
        */

        if ($existingUser && $existingUser->phone_verified_at) {
            return redirect()
                ->route('login')
                ->withInput($request->only('dial_code', 'phone'))
                ->with('status', 'That number is already registered. Sign in with your phone number.');
        }

        // Generate OTP
        $code = rand(100000, 999999);

        // Invalidate old OTPs for this phone
        OtpVerification::where('phone', $fullPhone)
            ->whereNull('verified_at')
            ->update(['expires_at' => now()->subMinute()]);

        // Create new OTP
        $otp = OtpVerification::create([
            'phone' => $fullPhone,
            'code' => Hash::make($code),
            'purpose' => $existingUser ? 'login' : 'register',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send SMS via Arkesel
        $smsService = new SmsService;
        $smsMessageId = $smsService->sendOtp($fullPhone, $code);
        $smsSent = $smsMessageId !== null;

        $otp->update([
            'sms_message_id' => $smsMessageId,
            'sms_status' => $smsSent ? 'SUBMITTED' : 'FAILED',
        ]);

        // Log OTP for development
        Log::info('OTP sent', [
            'phone' => $fullPhone,
            'sms_message_id' => $smsMessageId,
            'purpose' => $existingUser ? 'login' : 'register',
            'sms_sent' => $smsSent,
        ]);

        if (app()->environment('local')) {
            session(['otp_dev_code' => $code]);
        }

        // Store in session
        session([
            'phone_auth' => [
                'phone' => $request->phone,
                'dial_code' => $request->dial_code,
                'country_code' => $request->country_code,
                'full_phone' => $fullPhone,
                'source' => $request->source ?? 'direct',
                'name' => $request->name,
                'role' => $request->role,
                'school_name' => $request->school_name,
            ],
        ]);

        if ($smsSent || app()->environment('local')) {
            return redirect()->route('phone.verify')->with('status', 'OTP sent successfully! Check your phone.');
        }

        return redirect()->route('phone.verify')->with('status', 'OTP sent. If you don\'t receive it, please try again.');
    }

    public function showVerify()
    {
        if (! session('phone_auth')) {
            return redirect()->route('phone.register');
        }

        if (Auth::check() && Auth::user()->phone_verified_at) {
            return redirect()->intended(route('learning-resources'));
        }

        return view('auth.phone-verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $phoneAuth = session('phone_auth');

        if (! $phoneAuth) {
            return redirect()->route('phone.register')->withErrors(['code' => 'Session expired. Please try again.']);
        }

        $fullPhone = $phoneAuth['full_phone'];

        $otp = OtpVerification::where('phone', $fullPhone)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $otp) {
            return back()->withErrors(['code' => 'Invalid or expired OTP. Please request a new one.']);
        }

        if ($otp->attempts >= 3) {
            return back()->withErrors(['code' => 'Too many attempts. Please request a new OTP.']);
        }

        if (! Hash::check($request->code, $otp->code)) {
            $otp->increment('attempts');

            return back()->withErrors(['code' => 'Invalid OTP code.']);
        }

        // Mark OTP as verified
        $otp->update(['verified_at' => now()]);

        // Find or create user
        $user = User::where('phone', $phoneAuth['phone'])
            ->where('dial_code', $phoneAuth['dial_code'])
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => $phoneAuth['name'] ?? 'User '.substr($phoneAuth['phone'], -4),
                'school_name' => $phoneAuth['school_name'] ?? null,
                'phone' => $phoneAuth['phone'],
                'dial_code' => $phoneAuth['dial_code'],
                'country_code' => $phoneAuth['country_code'],
                'phone_verified_at' => now(),
                'registration_source' => $phoneAuth['source'] ?? 'direct',
                'role' => $phoneAuth['role'] ?? 'student',
                'last_login_at' => now(),
            ]);
        } else {
            $user->update([
                'phone_verified_at' => $user->phone_verified_at ?? now(),
                'last_login_at' => now(),
            ]);
        }

        Auth::login($user);

        $source = $phoneAuth['source'] ?? 'direct';
        $dialCode = $phoneAuth['dial_code'] ?? '';
        $phone = $phoneAuth['phone'] ?? '';
        $countryCode = $phoneAuth['country_code'] ?? null;

        // Clear session
        session()->forget('phone_auth');

        // Redirect to the learning resource the student chose, or the default.
        return redirect()
            ->intended($this->defaultRedirectForSource($source))
            ->with('status', 'Registration successful!')
            ->withCookie($this->rememberPhoneCookie($dialCode, $phone, $countryCode));
    }

    public function resendOtp(Request $request)
    {
        $phoneAuth = session('phone_auth');

        if (! $phoneAuth) {
            return redirect()->route('phone.register')->withErrors(['code' => 'Session expired. Please try again.']);
        }

        $fullPhone = $phoneAuth['full_phone'];

        // Rate limiting - check recent OTP
        $recentOtp = OtpVerification::where('phone', $fullPhone)
            ->where('created_at', '>', now()->subMinute())
            ->first();

        if ($recentOtp) {
            return back()->withErrors(['code' => 'Please wait before requesting another OTP.']);
        }

        // Generate new OTP
        $code = rand(100000, 999999);

        OtpVerification::where('phone', $fullPhone)
            ->whereNull('verified_at')
            ->update(['expires_at' => now()->subMinute()]);

        $otp = OtpVerification::create([
            'phone' => $fullPhone,
            'code' => Hash::make($code),
            'purpose' => 'register',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $smsService = new SmsService;
        $smsMessageId = $smsService->sendOtp($fullPhone, $code);

        $otp->update([
            'sms_message_id' => $smsMessageId,
            'sms_status' => $smsMessageId !== null ? 'SUBMITTED' : 'FAILED',
        ]);

        Log::info('OTP resent', [
            'phone' => $fullPhone,
            'sms_message_id' => $smsMessageId,
            'sms_sent' => $smsMessageId !== null,
        ]);

        if (app()->environment('local')) {
            session(['otp_dev_code' => $code]);
        }

        return back()->with('status', 'New OTP sent successfully!');
    }

    /**
     * Convert a country dial code and local number into E.164 format.
     */
    private function normalisePhone(string $dialCode, string $phone): string
    {
        $dial = ltrim((string) preg_replace('/\D+/', '', $dialCode), '0');
        $local = ltrim((string) preg_replace('/\D+/', '', $phone), '0');

        if ($dial !== '' && str_starts_with($local, $dial)) {
            $local = substr($local, strlen($dial));
        }

        return '+'.$dial.$local;
    }

    /**
     * Where a new or returning student lands when no specific page was
     * requested. The learning resource they picked is mapped from the
     * registration "source" (peer, ai, games) and falls back to the hub.
     */
    private function defaultRedirectForSource(?string $source): string
    {
        return match ($source) {
            'peer' => route('peer.join'),
            'ai' => url('/ai-tutor'),
            'games' => route('games.index'),
            default => route('learning-resources'),
        };
    }

    /**
     * A long-lived cookie that remembers the last phone number used to sign
     * in, so returning students on the same browser do not have to type it.
     */
    private function rememberPhoneCookie(string $dialCode, string $phone, ?string $countryCode = null): Cookie
    {
        return cookie(
            'calmathics_phone',
            json_encode([
                'dial_code' => $dialCode,
                'phone' => $phone,
                'country_code' => $countryCode,
            ]),
            60 * 24 * 365
        );
    }

    /**
     * Read the remembered phone number (if any) for pre-filling the form.
     *
     * @return array{dial_code: ?string, phone: ?string, country_code: ?string}
     */
    private function rememberedPhone(Request $request): array
    {
        $raw = $request->cookie('calmathics_phone');

        if (! is_string($raw) || $raw === '') {
            return ['dial_code' => null, 'phone' => null, 'country_code' => null];
        }

        $data = json_decode($raw, true);

        if (! is_array($data)) {
            return ['dial_code' => null, 'phone' => null, 'country_code' => null];
        }

        return [
            'dial_code' => $data['dial_code'] ?? null,
            'phone' => $data['phone'] ?? null,
            'country_code' => $data['country_code'] ?? null,
        ];
    }
}
