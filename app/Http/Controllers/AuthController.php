<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where(function ($query) {
                $query->where('is_active', true)
                    ->orWhere(function ($query) {
                        $query->where('registration_pending', true)
                            ->where('role', UserRole::Student->value);
                    });
            })
            ->where(function ($query) use ($credentials) {
                $query->where('email', $credentials['identifier'])
                    ->orWhere('identity', $credentials['identifier']);
            })
            ->first();

        if (! $user || ! Auth::attempt([
            'email' => $user->email,
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['identifier' => 'Identitas atau kata sandi tidak sesuai.'])
                ->onlyInput('identifier');
        }

        $request->session()->regenerate();

        $destination = $user->role->canViewDashboard()
            ? route('dashboard.index')
            : route('reports.index');

        return redirect()->intended($destination);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
