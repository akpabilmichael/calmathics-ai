<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePhoneVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('phone.register')->with('info', 'Please register with your phone number to access this feature.');
        }

        $user = auth()->user();

        /*
         * Staff accounts authenticate with email and may not have a phone
         * number attached. They must still be able to reach staff-accessible
         * areas such as CalMathics AI and the games.
         */
        if (in_array($user->role, ['admin', 'coordinator'], true)) {
            return $next($request);
        }

        if (! $user->phone_verified_at) {
            if (! $user->phone || ! $user->dial_code) {
                return redirect()->route('phone.register')->with('info', 'Please complete your registration with your phone number.');
            }

            session([
                'phone_auth' => [
                    'phone' => $user->phone,
                    'dial_code' => $user->dial_code,
                    'country_code' => $user->country_code,
                    'full_phone' => ltrim($user->dial_code, '+').$user->phone,
                    'source' => $user->registration_source ?? 'direct',
                ],
            ]);

            return redirect()->route('phone.verify')->with('info', 'Please verify your phone number.');
        }

        return $next($request);
    }
}
