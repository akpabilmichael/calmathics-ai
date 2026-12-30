<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public ?string $school_name = '';
    public ?string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name ?? '';
        $this->school_name = Auth::user()->school_name ?? '';
        $this->email = Auth::user()->email ?? '';
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <form wire:submit="updateProfileInformation" class="form-grid">
        <div class="field">
            <label for="name">Full name</label>
            <input wire:model="name" id="name" name="name" type="text" required autocomplete="name">
            @error('name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="school_name">School</label>
            <input wire:model="school_name" id="school_name" name="school_name" type="text" autocomplete="organization" placeholder="e.g. OLL Senior High School">
            @error('school_name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email address</label>
            <input wire:model="email" id="email" name="email" type="email" autocomplete="username">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <p class="hint">
                    Your email address is unverified.
                    <button type="button" wire:click.prevent="sendVerification" style="border: 0; background: none; padding: 0; cursor: pointer; text-decoration: underline; color: var(--blue-600); font: inherit;">
                        Re-send the verification email
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="saved">A new verification link has been sent to your email address.</p>
                @endif
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="updateProfileInformation">
                Save changes
            </button>

            <span
                class="saved"
                x-data="{ shown: false }"
                x-init="@this.on('profile-updated', () => { shown = true; setTimeout(() => shown = false, 2500); })"
                x-show="shown"
                style="display: none;"
            >Saved.</span>
        </div>
    </form>
</section>
