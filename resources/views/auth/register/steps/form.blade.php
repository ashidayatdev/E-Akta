<div class="mb-8">
    <div class="flex items-center justify-between max-w-md mx-auto lg:mx-0 mb-6">
        <!-- Step 1 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-gray-200 text-white flex items-center justify-center font-semibold step-active">
                1
            </div>
            <span class="text-xs mt-2 text-gray-500 font-medium">Data Profil</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-gray-200 mx-2"></div>

        <!-- Step 2 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-gray-200 text-white flex items-center justify-center font-semibold">
                2
            </div>
            <span class="text-xs mt-2 text-gray-500">Verifikasi OTP</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-gray-200 mx-2"></div>

        <!-- Step 3 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-gray-200 text-white flex items-center justify-center font-semibold">
                3
            </div>
            <span class="text-xs mt-2 text-gray-500">Selesai</span>
        </div>
    </div>

    <div class="max-w-md mx-auto lg:mx-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h1>
        <p class="text-gray-600">Daftar sebagai profesional kesehatan</p>
    </div>
</div>

<!-- Form Registration -->
<form id="registrationForm" class="space-y-6 max-w-md mx-auto lg:mx-0" method="POST"
    action="{{ route('register.attempt') }}">
    @csrf
    <!-- Tambahkan ini untuk menampilkan error -->
    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li class="text-red-600">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    <!-- Step 1: Personal Data -->
    <div id="step1" class="step-content">
        <!-- NIK -->
        <div class="mb-4">
            <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">
                NIK
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-person text-gray-400"></i>
                </div>
                <input type="text" id="nik" name="nik"
                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="3274 **** **** ****" {{-- required --}} />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <!-- First Name -->
            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Depan
                </label>
                <input type="text" id="first_name" name="first_name"
                    class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Nama depan" {{-- required --}} />
            </div>

            <!-- Last Name -->
            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Belakang
                </label>
                <input type="text" id="last_name" name="last_name"
                    class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Nama belakang" {{-- required --}} />
            </div>
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Alamat Email
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input type="email" id="email" name="email"
                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="anda@email.com" {{-- required --}} />
            </div>
        </div>

        <!-- Phone Number -->
        <div class="mb-4">
            <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                Nomor Telepon
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-phone text-gray-400"></i>
                </div>
                <input type="tel" id="no_hp" name="no_hp"
                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="081234567890" {{-- required --}} />
            </div>
        </div>

        <!-- Profession -->
        <div class="mb-4">
            <label for="profession" class="block text-sm font-medium text-gray-700 mb-2">
                Profesi
            </label>
            <select id="profession" name="profession"
                class="cursor-pointer block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                {{-- required --}}>
                <option value="">Pilih profesi</option>
                <option value="bidan">Bidan</option>
                <option value="dokter">Dokter</option>
                <option value="perawat">Perawat</option>
                <option value="admin_rs">Admin Rumah Sakit</option>
            </select>
        </div>

        <!-- License Number -->
        <div class="mb-4">
            <label for="license_number" class="block text-sm font-medium text-gray-700 mb-2">
                Nomor Lisensi (SIP/STR)
            </label>
            <input type="text" id="license_number" name="license_number"
                class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                placeholder="Nomor lisensi profesional" {{-- required --}} />
        </div>

        <!-- Institution -->
        <div class="mb-4">
            <label for="institution" class="block text-sm font-medium text-gray-700 mb-2">
                Institusi
            </label>
            <input type="text" id="institution" name="institution"
                class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                placeholder="Rumah Sakit/Puskesmas/Praktik" {{-- required --}} />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label for="provinsi" class="block text-sm font-medium text-gray-700 mb-2">
                    Provinsi
                </label>
                <input type="text" id="provinsi" name="provinsi"
                    class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Provinsi">
            </div>

            <div>
                <label for="kabupaten" class="block text-sm font-medium text-gray-700 mb-2">
                    Kabupaten
                </label>
                <input type="text" id="kabupaten" name="kabupaten"
                    class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Kabupaten">
            </div>

            <div>
                <label for="kecamatan" class="block text-sm font-medium text-gray-700 mb-2">
                    Kecamatan
                </label>
                <input type="text" id="kecamatan" name="kecamatan"
                    class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Kecamatan">
            </div>

            <div>
                <label for="kelurahan" class="block text-sm font-medium text-gray-700 mb-2">
                    Kelurahan
                </label>
                <input type="text" id="kelurahan" name="kelurahan"
                    class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Kelurahan">
            </div>

            <div class="md:col-span-2">
                <label for="kode_wilayah" class="block text-sm font-medium text-gray-700 mb-2">
                    Kode Wilayah
                </label>
                <input type="text" id="kode_wilayah" name="kode_wilayah"
                    class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Kode Wilayah">
            </div>

        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                Kata Sandi
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="password" name="password"
                    class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Minimal 8 karakter" minlength="8" {{-- required --}} />
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center"
                    onclick="togglePassword('password')">
                    <i class="cursor-pointer fas fa-eye text-gray-400 hover:text-gray-600"></i>
                </button>
            </div>
            <div class="mt-2 text-xs text-gray-500">
                <div id="password-strength" class="space-y-1">
                    <div class="flex items-center" id="length-check">
                        <i class="fas fa-times text-red-500 mr-2"></i>
                        <span>Minimal 8 karakter</span>
                    </div>
                    <div class="flex items-center" id="complexity-check">
                        <i class="fas fa-times text-red-500 mr-2"></i>
                        <span>Mengandung angka dan huruf</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">
                Konfirmasi Kata Sandi
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="confirmPassword" name="password_confirmation"
                    class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Ketik ulang kata sandi" {{-- required --}} />
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center"
                    onclick="togglePassword('confirmPassword')">
                    <i class="cursor-pointer fas fa-eye text-gray-400 hover:text-gray-600"></i>
                </button>
            </div>
            <div id="password-match" class="mt-1 text-xs text-red-500 hidden">
                <i class="cursor-pointer fas fa-times mr-1"></i>Kata sandi tidak cocok
            </div>
        </div>

        <!-- Terms Agreement -->
        <div class="flex items-start mb-4">
            <input type="checkbox" id="terms"
                class="cursor-pointer w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mt-1"
                {{-- required --}} />
            <label for="terms" class="ml-2 text-sm text-gray-700">
                Saya setuju dengan
                <a href="/terms" class="text-blue-600 hover:text-blue-500 font-medium">Syarat & Ketentuan</a>
                dan
                <a href="/privacy" class="text-blue-600 hover:text-blue-500 font-medium">Kebijakan Privasi</a>
            </label>
        </div>

        <!-- Next Button -->
        <button type="submit"
            class="cursor-pointer w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors shadow-lg shadow-blue-200">
            Lanjutkan ke Verifikasi
            <i class="fas fa-arrow-right ml-2"></i>
        </button>

        <!-- Login Link -->
        <div class="text-center mt-8">
            <p class="text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                    class="font-semibold text-blue-600 hover:text-blue-500 transition-colors">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</form>
