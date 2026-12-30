<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.staff-auth')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if (auth()->user()->role === 'admin') {
            $this->redirectRoute('admin.dashboard', navigate: true);

            return;
        }

        if (auth()->user()->isTimeManager()) {
            $this->redirectRoute('admin.time.dashboard', navigate: true);

            return;
        }

        $this->redirectIntended(
            default: route('dashboard', absolute: false),
            navigate: true
        );
    }
}; ?>

<div class="auth-card">
    <span class="auth-kicker">Admin Access</span>
    <h2>Staff &amp; Admin Login</h2>
    <p class="auth-sub">Sign in with your CalMathics staff email to continue.</p>

    @if (session('status'))
        <div class="auth-alert" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="login" class="auth-form">
        <div class="auth-field">
            <label for="email">Email address</label>
            <input
                wire:model="form.email"
                id="email"
                class="auth-input"
                type="email"
                name="email"
                placeholder="you@calmathics.com"
                required
                autofocus
                autocomplete="username"
            >
            @error('form.email')
                <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-field" x-data="{ showPassword: false }">
            <label for="password">Password</label>
            <div class="auth-input-wrap">
                <input
                    wire:model="form.password"
                    id="password"
                    class="auth-input has-icon"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
                <button
                    type="button"
                    class="auth-toggle"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Hide password' : 'Show password'"
                >
                    <svg x-show="!showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <svg x-show="showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: none;">
                        <path d="M3 3l18 18"></path>
                        <path d="M10.6 5.7A10.9 10.9 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a17.7 17.7 0 0 1-3.1 4"></path>
                        <path d="M6.4 6.4A17.7 17.7 0 0 0 2.5 12s3.5 6.5 9.5 6.5a10.9 10.9 0 0 0 4.1-.8"></path>
                    </svg>
                </button>
            </div>
            @error('form.password')
                <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-row">
            <label class="auth-check" for="remember">
                <input wire:model="form.remember" id="remember" type="checkbox" name="remember">
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a class="auth-forgot" href="{{ route('password.request') }}" wire:navigate>Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="auth-submit" wire:loading.attr="disabled" wire:target="login">
            <span wire:loading.remove wire:target="login">Sign In</span>
            <span wire:loading wire:target="login">Signing in...</span>
            <svg wire:loading.remove wire:target="login" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6"></path>
            </svg>
        </button>
    </form>

    <p class="auth-alt">
        Student or teacher?
        <a href="{{ route('login') }}" wire:navigate>Sign in with your phone</a>.
    </p>
</div>
