<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsurePeerActive;
use App\Http\Middleware\EnsurePeerDiscussionAccess;
use App\Http\Middleware\EnsurePeerEnrolled;
use App\Http\Middleware\EnsurePeerMentor;
use App\Http\Middleware\EnsurePhoneVerified;
use App\Http\Middleware\EnsureTimeAccess;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'phone.verified' => EnsurePhoneVerified::class,
            'peer.enrolled' => EnsurePeerEnrolled::class,
            'peer.active' => EnsurePeerActive::class,
            'peer.discussions' => EnsurePeerDiscussionAccess::class,
            'peer.mentor' => EnsurePeerMentor::class,
            'time.access' => EnsureTimeAccess::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'payments/paystack/webhook',
            'webhooks/arkesel/sms',
        ]);

        $middleware->trustProxies(at: env('TRUSTED_PROXIES'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
