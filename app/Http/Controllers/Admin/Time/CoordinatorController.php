<?php

namespace App\Http\Controllers\Admin\Time;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoordinatorController extends Controller
{
    public function index(): View
    {
        return view('admin.time.coordinators.index', [
            'coordinators' => User::query()
                ->where('role', 'coordinator')
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => 'coordinator',
            'password' => $data['password'],
        ]);

        return back()->with('status', 'TiME coordinator account created. They can sign in at the staff login page.');
    }

    public function revoke(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'coordinator', 404);

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['coordinator' => 'You cannot revoke your own access.']);
        }

        $user->update(['role' => 'student']);

        return back()->with('status', 'Coordinator access revoked.');
    }
}
