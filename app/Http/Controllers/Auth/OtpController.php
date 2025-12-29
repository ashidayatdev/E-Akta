<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Otp;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    private const OTP_LENGTH = 6;
    private const OTP_EXPIRY_MINUTES = 10;
    private const RESEND_COOLDOWN_MINUTES = 5;
    private const MAX_RESEND_ATTEMPTS = 3;

    public function verifyForm(Request $request)
    {
        $email = $this->getEmailFromSessionOrRequest($request);

        if (!$email) {
            return redirect()->route('login');
        }

        return view('auth.register.index', ['email' => $email, 'step' => 'verify']);
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'code'  => 'required|digits:' . self::OTP_LENGTH,
        ]);

        $user = $this->getUserByEmail($validated['email']);
        if (!$user) {
            return back()->withErrors(['email' => 'User tidak ditemukan.']);
        }

        $otp = $this->getValidOtpForUser($user);
        if (!$otp) {
            return back()->withErrors([
                'code' => 'Kode OTP tidak ditemukan atau telah kedaluwarsa.'
            ]);
        }

        if (!$this->isOtpValid($otp, $validated['code'])) {
            return back()->withErrors([
                'code' => 'Kode OTP salah atau telah kadaluarsa.'
            ]);
        }

        $this->markOtpAsUsed($otp);
        $this->verifyUserEmail($user);

        session()->forget('email');

        return redirect()
            ->route('register.status')
            ->with('status', 'Akun berhasil dibuat. Aktivasi akan dilakukan dalam 1x24 jam.');
    }


    public function resend(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email'
        ]);

        $user = $this->getUserByEmail($validated['email']);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        if ($this->isResendRateLimited($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Terlalu sering meminta kode. Coba lagi nanti.'
            ], 429);
        }

        $code = $this->generateOtpCode();
        $expiresAt = now()->addMinutes(self::OTP_EXPIRY_MINUTES);

        $this->createOtp($user->id, $code, $expiresAt);
        $this->sendOtpEmail($user->email, $code, $expiresAt);

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP baru telah dikirim'
        ]);
    }

    public function registerStatus()
    {
        return view('auth.register.index', ['step' => 'message']);
    }

    private function getEmailFromSessionOrRequest(Request $request): ?string
    {
        return session('email') ?? $request->input('email');
    }

    private function getUserByEmail(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function getValidOtpForUser(User $user)
    {
        return $user->otps()
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();
    }

    private function isOtpValid($otp, string $code): bool
    {
        return $otp && Hash::check($code, $otp->code_hash);
    }

    private function markOtpAsUsed(Otp $otp): void
    {
        $otp->update(['used' => true]);
    }

    private function verifyUserEmail(User $user): void
    {
        $user->update(['email_verified_at' => now()]);
    }

    private function isResendRateLimited(User $user): bool
    {
        $recentCount = $user->otps()
            ->where('created_at', '>=', now()->subMinutes(self::RESEND_COOLDOWN_MINUTES))
            ->count();

        return $recentCount >= self::MAX_RESEND_ATTEMPTS;
    }

    private function generateOtpCode(): int
    {
        $min = pow(10, self::OTP_LENGTH - 1);
        $max = pow(10, self::OTP_LENGTH) - 1;

        return random_int($min, $max);
    }

    private function createOtp(int $userId, int $code, $expiresAt): void
    {
        Otp::create([
            'user_id' => $userId,
            'code_hash' => Hash::make($code),
            'expires_at' => $expiresAt,
        ]);
    }

    private function sendOtpEmail(string $email, int $code, $expiresAt): void
    {
        Mail::to($email)->send(new OtpMail($code, $expiresAt));
    }
}