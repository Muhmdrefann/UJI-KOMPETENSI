<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $identity = $request->input('identity');
        $email = $request->input('email');

        $request->merge([
            'identity' => is_string($identity) ? trim($identity) : $identity,
            'email' => is_string($email) ? strtolower(trim($email)) : $email,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'identity' => ['required', 'string', 'max:255', Rule::unique('users', 'identity')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'identity' => $validated['identity'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::Student,
            'is_active' => false,
            'registration_pending' => true,
        ]);

        $user->sendEmailVerificationNotification();

        return redirect()
            ->route('login')
            ->with('success', 'Pendaftaran berhasil. Silakan verifikasi email Anda sebelum masuk.');
    }
}
