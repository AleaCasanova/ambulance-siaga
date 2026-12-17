<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! config('auth.otp_enabled', true) || $request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal mengirim email verifikasi: ' . $e->getMessage());

            return back()->with('error', 'Server email (SMTP) belum dikonfigurasi. Silakan gunakan verifikasi OTP atau hubungi admin.');
        }

        return back()->with('status', 'verification-link-sent');
    }
}
