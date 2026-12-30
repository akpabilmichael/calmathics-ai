<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section>
    <details class="danger-details" @if ($errors->isNotEmpty()) open @endif>
        <summary>I understand, show the confirmation</summary>

        <form wire:submit="deleteUser" class="danger-form">
            <div class="field">
                <label for="delete_password">Confirm with your password</label>
                <input
                    wire:model="password"
                    id="delete_password"
                    name="password"
                    type="password"
                    placeholder="Your current password"
                    autocomplete="current-password"
                >
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-danger" wire:loading.attr="disabled" wire:target="deleteUser">
                Delete account
            </button>
        </form>
    </details>
</section>
