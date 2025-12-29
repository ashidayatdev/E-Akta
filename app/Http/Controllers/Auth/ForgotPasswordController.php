<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordResetOtp;
use App\Mail\PasswordResetOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    private const MAX_ATTEMPTS_PER_MINUTES = 3;
    private const OTP_LIFETIME_MINUTES = 10;
    private const COOLDOWN_MINUTES = 5;
    private const OTP_LENGTH = 6;

    public function requestForm()
    {
        return view('auth.forgot.index', ['step' => 'request']);
    }

    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'Email tidak ditemukan dalam sistem.'
        ]);

        $email = $validated['email'];
        
        if ($this->isRateLimited($email)) {
            return back()->withErrors([
                'email' => 'Terlalu banyak permintaan. Coba lagi dalam ' . self::COOLDOWN_MINUTES . ' menit.'
            ]);
        }

        $user = User::where('email', $email)->first();
        $otp = $this->generateOtp();
        $expiresAt = now()->addMinutes(self::OTP_LIFETIME_MINUTES);

        $this->storeOtp($email, $otp, $expiresAt);
        $this->sendOtpEmail($user->email, $otp, $expiresAt);

        session(['reset_email' => $email]);

        return redirect()->route('password.reset.verify')
            ->with('status', 'Kode OTP telah dikirim ke email Anda.');
    }

    public function verifyForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.forgot.index', ['step' => 'verify']);
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'otp' => 'required|digits:' . self::OTP_LENGTH
        ]);

        $email = session('reset_email');
        $resetOtp = $this->getLatestValidOtp($email);

        if (!$resetOtp || !Hash::check($validated['otp'], $resetOtp->otp)) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah atau sudah kadaluarsa.'
            ]);
        }

        $resetOtp->update(['used' => true]);
        session(['reset_verified' => true]);

        return redirect()->route('password.reset.form');
    }

    public function resetForm()
    {
        if (!session('reset_verified')) {
            return redirect()->route('password.request');
        }

        return view('auth.forgot.index', ['step' => 'reset']);
    }

    public function resetPassword(Request $request)
    {
        if (!session('reset_verified')) {
            return redirect()->route('password.request');
        }

        $validated = $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        $email = session('reset_email');
        $user = User::where('email', $email)->firstOrFail();

        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        $this->cleanupOtp($email);
        $this->clearResetSession($request);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }

    public function resendOtp(Request $request)
    {
        $email = session('reset_email');

        if (!$email) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email tidak ditemukan. Silakan kembali ke halaman sebelumnya.'
                ], 400);
            }
            return redirect()->route('password.request');
        }

        $user = User::where('email', $email)->first();
        $otp = $this->generateOtp();
        $expiresAt = now()->addMinutes(self::OTP_LIFETIME_MINUTES);

        $this->storeOtp($email, $otp, $expiresAt);
        $this->sendOtpEmail($user->email, $otp, $expiresAt);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kode OTP baru telah dikirim.'
            ]);
        }

        return back()->with('status', 'Kode OTP baru telah dikirim.');
    }


    private function isRateLimited(string $email): bool
    {
        $recentAttempts = PasswordResetOtp::where('email', $email)
            ->where('created_at', '>=', now()->subMinutes(self::COOLDOWN_MINUTES))
            ->count();

        return $recentAttempts >= self::MAX_ATTEMPTS_PER_MINUTES;
    }

    private function generateOtp(): int
    {
        $min = pow(10, self::OTP_LENGTH - 1);
        $max = pow(10, self::OTP_LENGTH) - 1;

        return random_int($min, $max);
    }

    private function storeOtp(string $email, int $otp, $expiresAt): void
    {
        PasswordResetOtp::create([
            'email' => $email,
            'otp' => Hash::make($otp),
            'expires_at' => $expiresAt
        ]);
    }

    private function sendOtpEmail(string $email, int $otp, $expiresAt): void
    {
        Mail::to($email)->send(new PasswordResetOtpMail($otp, $expiresAt));
    }

    private function getLatestValidOtp(string $email)
    {
        return PasswordResetOtp::where('email', $email)
            ->valid()
            ->latest()
            ->first();
    }

    private function cleanupOtp(string $email): void
    {
        PasswordResetOtp::where('email', $email)->delete();
    }

    private function clearResetSession(Request $request): void
    {
        $request->session()->forget(['reset_email', 'reset_verified']);
    }
}