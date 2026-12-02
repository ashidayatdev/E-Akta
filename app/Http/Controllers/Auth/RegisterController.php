<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Person;
use App\Models\Otp;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    private const OTP_LENGTH = 6;
    private const OTP_EXPIRY_MINUTES = 10;
    private const PASSWORD_MIN_LENGTH = 6;
    private const LICENSE_NUMBER_LENGTH = 16;
    private const PHONE_NUMBER_MIN_LENGTH = 10;
    private const PHONE_NUMBER_MAX_LENGTH = 15;

    public function registerForm()
    {
        return view('auth.register.index', ['step' => 'form']);
    }

    public function register(Request $request)
    {
        $validated = $this->validateRegistrationData($request);

        // cari person berdasarkan NIK
        $person = Person::where('nik', $validated['nik'])->first();

        if ($person) {
            // cek apakah person sudah punya akun
            if ($person->user) {
                return back()->withErrors([
                    'nik' => 'NIK ini sudah terdaftar dan memiliki akun.',
                ]);
            }
        } else {
            // kalau belum ada, buat person baru
            $person = $this->createPerson($validated);
        }

        // buat user dan hubungkan ke person
        $user = $this->createUser($validated, $person->id);

        $this->sendVerificationOtp($user);

        return redirect()->route('otp.verify.form')->with([
            'email' => $user->email,
            'status' => 'Kode OTP telah dikirim ke email.',
        ]);
    }


    private function validateRegistrationData(Request $request): array
    {
        return $request->validate([
            'nik'             => 'required|string|max:255',
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'no_hp'           => 'required|string|min:' . self::PHONE_NUMBER_MIN_LENGTH . '|max:' . self::PHONE_NUMBER_MAX_LENGTH . '|regex:/^[0-9]+$/',
            'profession'      => 'required|string|max:255',
            'license_number'  => 'required|string|size:' . self::LICENSE_NUMBER_LENGTH . '|unique:users,license_number',
            'institution'     => 'required|string|max:255',
            'provinsi'       => 'required|string|max:255',
            'kabupaten'      => 'required|string|max:255',
            'kecamatan'      => 'required|string|max:255',
            'kelurahan'      => 'required|string|max:255',
            'kode_wilayah'   => 'required|string|max:10',
            'password'        => 'required|confirmed|min:' . self::PASSWORD_MIN_LENGTH,
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex'    => 'Nomor HP hanya boleh berisi angka.',
            'license_number.size' => 'Nomor lisensi harus tepat ' . self::LICENSE_NUMBER_LENGTH . ' karakter.',
        ]);
    }

    private function createPerson(array $data): Person
    {
        return Person::create([
            'nik' => $data['nik'],
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'phone'      => $data['no_hp'],
            'profession' => $data['profession'],
            'provinsi'   => $data['provinsi'],
            'kabupaten'  => $data['kabupaten'],
            'kecamatan'  => $data['kecamatan'],
            'kelurahan'  => $data['kelurahan'],
            'kode_wilayah' => $data['kode_wilayah'],
        ]);
    }

    private function createUser(array $data, int $personId): User
    {
        return User::create([
            'email'          => $data['email'],
            'password'       => Hash::make($data['password']),
            'license_number' => $data['license_number'],
            'institution'    => $data['institution'],
            'person_id'      => $personId,
        ]);
    }

    private function sendVerificationOtp(User $user): void
    {
        $code = $this->generateOtpCode();
        $expiresAt = now()->addMinutes(self::OTP_EXPIRY_MINUTES);

        $this->storeOtp($user->id, $code, $expiresAt);
        $this->sendOtpEmail($user->email, $code, $expiresAt);
    }

    private function generateOtpCode(): int
    {
        $min = pow(10, self::OTP_LENGTH - 1);
        $max = pow(10, self::OTP_LENGTH) - 1;

        return random_int($min, $max);
    }

    private function storeOtp(int $userId, int $code, $expiresAt): void
    {
        Otp::create([
            'user_id'    => $userId,
            'code_hash'  => Hash::make($code),
            'expires_at' => $expiresAt,
        ]);
    }

    private function sendOtpEmail(string $email, int $code, $expiresAt): void
    {
        Mail::to($email)->send(new OtpMail($code, $expiresAt));
    }
}