<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function loginForm()
    {
        return view('auth.login.index');
    }

    public function login(Request $request)
    {
        $credentials = $this->validateCredentials($request);

        if (!Auth::attempt($credentials, $request->filled('remember'))) {
            return $this->handleFailedLogin();
        }

        $user = Auth::user();

        if (!$user->email_verified_at) {
            return $this->handleUnverifiedUser($user);
        }

        if (!$user->is_active) {
            return $this->handleInactiveUser();
        }

        return $this->handleSuccessfulLogin($request, $user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function validateCredentials(Request $request): array
    {
        return $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
    }

    private function handleFailedLogin()
    {
        return back()->with([
            'error' => 'Email atau password salah.'
        ]);
    }

    private function handleUnverifiedUser($user)
    {
        Auth::logout();

        return redirect()->route('otp.verify.form')->with([
            'email' => $user->email,
            'error' => 'Akun belum terverifikasi. Masukkan OTP yang dikirim ke email.'
        ]);
    }

    private function handleInactiveUser()
    {
        Auth::logout();

        return redirect()->route('login')->with([
            'error' => 'Akun anda dinonaktifkan.'
        ]);
    }

    private function handleSuccessfulLogin(Request $request, $user)
    {
        $request->session()->regenerate();

        return $this->redirectBasedOnRole($user);
    }

    private function redirectBasedOnRole($user)
    {
        $redirects = [
            'admin' => fn() => redirect()->route('admin.dashboard'),
            'user' => fn() => redirect()->route('user.dashboard'),
        ];

        if (isset($redirects[$user->role])) {
            return $redirects[$user->role]();
        }

        Auth::logout();

        return redirect()->route('login')->withErrors([
            'email' => 'Role tidak dikenali.'
        ]);
    }
}