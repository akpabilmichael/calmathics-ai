<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AiTutorController;
use App\Http\Controllers\CalculatorDetectiveController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ChiefExaminerController;
use App\Http\Controllers\GameChallengeController;
use App\Http\Controllers\KeyGamesController;
use App\Http\Controllers\PhoneAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SmsDeliveryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/learning-resources', function () {
    return view('learning-resources');
})->name('learning-resources');

Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['loc' => route('learning-resources'), 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['loc' => route('toolkit'), 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['loc' => route('programs'), 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => route('peer.landing'), 'changefreq' => 'weekly', 'priority' => '0.8'],
        ['loc' => route('peer.guidelines'), 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['loc' => route('team'), 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['loc' => route('faq'), 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['loc' => route('bulk-orders'), 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['loc' => route('legal.privacy'), 'changefreq' => 'yearly', 'priority' => '0.2'],
        ['loc' => route('legal.terms'), 'changefreq' => 'yearly', 'priority' => '0.2'],
        ['loc' => route('legal.cookies'), 'changefreq' => 'yearly', 'priority' => '0.2'],
    ];

    return response()
        ->view('sitemap', [
            'urls' => $urls,
            'lastModified' => now()->toDateString(),
        ])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::get('/toolkit', function () {
    return view('toolkit');
})->name('toolkit');

Route::get('/programs', function () {
    return view('programs');
})->name('programs');

// Phone Authentication Routes
Route::get('/register/phone', [PhoneAuthController::class, 'showRegister'])->name('phone.register');
Route::post('/register/phone/send-otp', [PhoneAuthController::class, 'sendOtp'])->middleware('throttle:3,1')->name('phone.sendOtp');
Route::get('/register/phone/verify', [PhoneAuthController::class, 'showVerify'])->name('phone.verify');
Route::post('/register/phone/verify', [PhoneAuthController::class, 'verifyOtp'])->name('phone.verify.submit');
Route::post('/register/phone/resend', [PhoneAuthController::class, 'resendOtp'])->middleware('throttle:2,1')->name('phone.resend');

Route::match(['get', 'post'], '/webhooks/arkesel/sms', SmsDeliveryController::class)
    ->name('sms.delivery');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('checkout.store');

Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])
    ->middleware('signed')
    ->name('checkout.success');

Route::get('/bulk-orders', function () {
    return view('bulk-orders');
})->name('bulk-orders');

Route::get('/ai-tutor', function () {

    return view('ai-tutor');

})->middleware(['auth', 'phone.verified']);

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/team', function () {
    return view('team');
})->name('team');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/privacy', function () {
    return view('legal.privacy');
})->name('legal.privacy');

Route::get('/terms', function () {
    return view('legal.terms');
})->name('legal.terms');

Route::get('/cookies', function () {
    return view('legal.cookies');
})->name('legal.cookies');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/profile', [ProfileController::class, 'index'])
    ->middleware(['auth'])
    ->name('profile');

Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])
    ->middleware(['auth'])
    ->name('profile.avatar.update');

Route::post('/profile/avatar/remove', [ProfileController::class, 'removeAvatar'])
    ->middleware(['auth'])
    ->name('profile.avatar.remove');

Route::get('/profile/avatar', [ProfileController::class, 'avatar'])
    ->middleware(['auth'])
    ->name('profile.avatar');

Route::post('/ai-tutor/ask', [AiTutorController::class, 'ask'])
    ->middleware(['auth', 'phone.verified', 'throttle:ai-tutor'])
    ->name('ai-tutor.ask');

Route::post('/ai-tutor/transcribe', [AiTutorController::class, 'transcribe'])
    ->middleware(['auth', 'phone.verified', 'throttle:ai-transcribe'])
    ->name('ai-tutor.transcribe');

Route::post('/checkout/pay/{order}', [CheckoutController::class, 'pay'])
    ->middleware(['signed', 'throttle:10,1'])
    ->name('checkout.pay');

Route::get('/checkout/callback', [CheckoutController::class, 'callback'])
    ->name('checkout.callback');

Route::post('/payments/paystack/webhook', [CheckoutController::class, 'webhook'])
    ->name('payments.paystack.webhook');

Route::get('/checkout/paid/{order}', [CheckoutController::class, 'paid'])
    ->middleware('signed')
    ->name('checkout.paid');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin', [AdminDashboardController::class, 'index'])
    ->middleware('admin')
    ->name('admin.dashboard');

Route::get('/admin/users', [AdminUserController::class, 'index'])
    ->middleware('admin')
    ->name('admin.users.index');

Route::get('/admin/users/{user}', [AdminUserController::class, 'show'])
    ->middleware('admin')
    ->name('admin.users.show');

Route::get('/admin/orders', [AdminOrderController::class, 'index'])
    ->middleware('admin')
    ->name('admin.orders');

Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show'])
    ->middleware('admin')
    ->name('admin.orders.show');

Route::patch('/admin/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
    ->middleware('admin')
    ->name('admin.orders.status');

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Games
|--------------------------------------------------------------------------
*/

Route::get('/games', function () {
    return view('games.index');
})->middleware(['auth', 'phone.verified'])->name('games.index');

Route::get(
    '/games/calculator-detective',
    [CalculatorDetectiveController::class, 'index']
)->middleware(['auth', 'phone.verified'])
    ->name('games.calculator-detective');

Route::post(
    '/games/calculator-detective/start',
    [CalculatorDetectiveController::class, 'start']
)->middleware(['auth', 'phone.verified'])
    ->name('games.calculator-detective.start');

Route::post(
    '/games/calculator-detective/next',
    [CalculatorDetectiveController::class, 'next']
)->middleware(['auth', 'phone.verified'])
    ->name('games.calculator-detective.next');

Route::post(
    '/games/calculator-detective/replay',
    [CalculatorDetectiveController::class, 'replay']
)->middleware(['auth', 'phone.verified'])
    ->name('games.calculator-detective.replay');

Route::post(
    '/games/calculator-detective/answer',
    [CalculatorDetectiveController::class, 'answer']
)->middleware(['auth', 'phone.verified'])
    ->name('games.calculator-detective.answer');

Route::post(
    '/games/calculator-detective/generate/status',
    [CalculatorDetectiveController::class, 'generationStatus']
)->middleware(['auth', 'phone.verified'])
    ->name('games.calculator-detective.generate.status');

Route::get(
    '/games/chief-examiner',
    [ChiefExaminerController::class, 'index']
)->middleware(['auth', 'phone.verified'])
    ->name('games.chief-examiner');

Route::post(
    '/games/chief-examiner/start',
    [ChiefExaminerController::class, 'start']
)->middleware(['auth', 'phone.verified'])
    ->name('games.chief-examiner.start');

Route::post(
    '/games/chief-examiner/next',
    [ChiefExaminerController::class, 'next']
)->middleware(['auth', 'phone.verified'])
    ->name('games.chief-examiner.next');

Route::post(
    '/games/chief-examiner/replay',
    [ChiefExaminerController::class, 'replay']
)->middleware(['auth', 'phone.verified'])
    ->name('games.chief-examiner.replay');

Route::post(
    '/games/chief-examiner/answer',
    [ChiefExaminerController::class, 'answer']
)->middleware(['auth', 'phone.verified'])
    ->name('games.chief-examiner.answer');

Route::post(
    '/games/chief-examiner/generate/status',
    [ChiefExaminerController::class, 'generationStatus']
)->middleware(['auth', 'phone.verified'])
    ->name('games.chief-examiner.generate.status');

Route::post(
    '/games/challenge',
    [GameChallengeController::class, 'store']
)->middleware(['auth', 'phone.verified'])
    ->name('games.challenge.store');

Route::get(
    '/games/challenge/{token}',
    [GameChallengeController::class, 'show']
)->name('games.challenge.show');

/*
|--------------------------------------------------------------------------
| Key-entry games: Find the Key and Calculator Race
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'phone.verified'])
    ->prefix('games/{game}')
    ->whereIn('game', ['find-the-key', 'calculator-race', 'calculator-keyboard'])
    ->group(function () {
        Route::get('/', [KeyGamesController::class, 'show'])
            ->name('games.key-game');

        Route::post('/start', [KeyGamesController::class, 'start'])
            ->name('games.key-game.start');

        Route::post('/next', [KeyGamesController::class, 'next'])
            ->name('games.key-game.next');

        Route::post('/timeout', [KeyGamesController::class, 'timeout'])
            ->name('games.key-game.timeout');

        Route::post('/replay', [KeyGamesController::class, 'replay'])
            ->name('games.key-game.replay');

        Route::post('/answer', [KeyGamesController::class, 'answer'])
            ->name('games.key-game.answer');

        Route::post('/generate/status', [KeyGamesController::class, 'generationStatus'])
            ->name('games.key-game.status');
    });

require __DIR__.'/time.php';
require __DIR__.'/peer-learning.php';

require __DIR__.'/auth.php';
