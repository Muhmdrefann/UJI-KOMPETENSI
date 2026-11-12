<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('reports.index');
        }

        return view('auth.verify-email');
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();
        $request->fulfill();

        if ($user->registration_pending && $user->role === UserRole::Student) {
            $user->forceFill([
                'is_active' => true,
                'registration_pending' => false,
            ])->save();
        }

        return redirect()
            ->route('reports.index')
            ->with('success', 'Email berhasil diverifikasi. Akun Anda sudah aktif.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('reports.index');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('success', 'Tautan verifikasi telah dikirim ulang ke email Anda.');
    }
}
