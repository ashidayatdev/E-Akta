<!-- Breadcrumb -->
@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <strong class="font-bold">Whoops! </strong>
        <span>Ada beberapa masalah dengan input Anda:</span>
        <ul class="mt-2 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div id="success-message" class="mb-6">
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500 text-lg"></i>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm text-green-800 font-medium">
                        {{ session('success') }}
                    </p>
                </div>
                <button type="button" onclick="document.getElementById('success-message').remove()"
                    class="cursor-pointer ml-auto text-green-500 hover:text-green-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
@endif

<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tambah Pengguna Baru</h1>
            <p class="text-gray-600 mt-1">Input data pengguna baru ke dalam sistem</p>
        </div>
        <div class="flex items-center space-x-3">
            <button onclick="history.back()"
                class="cursor-pointer flex items-center space-x-2 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                <span>Kembali</span>
            </button>
            <button type="submit" form="userForm"
                class="cursor-pointer flex items-center space-x-2 px-4 py-2.5 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors font-medium">
                <i class="fas fa-save mr-2"></i>
                <span>Simpan Pengguna</span>
            </button>
        </div>
    </div>
</div>

<form action="{{ route('admin.users.store') }}" method="POST" id="userForm">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Data Pribadi -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Pribadi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- NIK -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIK <span
                                class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400"></i>
                            </div>
                            <input type="text" name="nik" value="{{ old('nik') }}" id="nik"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                placeholder="16 digit NIK" pattern="[0-9]{16}" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span
                                class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                placeholder="email@example.com" required>
                        </div>
                    </div>

                    <!-- First Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Depan <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Nama depan" required>
                    </div>

                    <!-- Last Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Belakang <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Nama belakang" required>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon <span
                                class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-400"></i>
                            </div>
                            <input type="tel" name="no_hp" value="{{ old('no_hp') }}"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                placeholder="081234567890" required>
                        </div>
                    </div>

                    <!-- Gender -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span
                                class="text-red-500">*</span></label>
                        <select name="gender"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                    </div>

                    <!-- Tempat Lahir -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                        <input type="text" name="birth_place" value="{{ old('birth_place') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Tempat lahir">
                    </div>

                    <!-- Alamat -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                        <textarea name="address" rows="3"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 resize-none"
                            placeholder="Alamat lengkap">{{ old('address') }}</textarea>
                    </div>

                    <!-- Nationality -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kewarganegaraan <span
                                class="text-red-500">*</span></label>
                        <select name="nationality"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="WNI">WNI</option>
                            <option value="WNA">WNA</option>
                        </select>
                    </div>

                    <!-- Kode Wilayah -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Wilayah</label>
                        <input type="text" name="kode_wilayah" value="{{ old('kode_wilayah') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Kode wilayah">
                    </div>
                </div>
            </div>

            <!-- Data Profesi -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Profesi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Profession -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Profesi <span
                                class="text-red-500">*</span></label>
                        <select name="profession"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="">Pilih Profesi</option>
                            <option value="bidan" {{ old('profession') == 'bidan' ? 'selected' : '' }}>Bidan</option>
                            <option value="dokter" {{ old('profession') == 'dokter' ? 'selected' : '' }}>Dokter
                            </option>
                            <option value="perawat" {{ old('profession') == 'perawat' ? 'selected' : '' }}>Perawat
                            </option>
                            <option value="admin_rs" {{ old('profession') == 'admin_rs' ? 'selected' : '' }}>Admin
                                Rumah Sakit</option>
                        </select>
                    </div>

                    <!-- License Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Lisensi (SIP/STR) <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="license_number" value="{{ old('license_number') }}" id="license_number"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Nomor lisensi" required>
                    </div>

                    <!-- Institution -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Institusi <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="institution" value="{{ old('institution') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Nama rumah sakit/puskesmas/klinik" required>
                    </div>

                    <!-- Provinsi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                        <input type="text" name="provinsi" value="{{ old('provinsi') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Provinsi">
                    </div>

                    <!-- Kabupaten -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kabupaten/Kota</label>
                        <input type="text" name="kabupaten" value="{{ old('kabupaten') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Kabupaten/Kota">
                    </div>

                    <!-- Kecamatan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Kecamatan">
                    </div>

                    <!-- Kelurahan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kelurahan/Desa</label>
                        <input type="text" name="kelurahan" value="{{ old('kelurahan') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Kelurahan/Desa">
                    </div>
                </div>
            </div>

            <!-- Akun & Akses -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Akun & Akses</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password <span
                                class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" name="password" id="password"
                                class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                placeholder="Minimal 8 karakter" minlength="8" required>
                            <button type="button" onclick="togglePassword('password')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="mt-2 space-y-1">
                            <div class="flex items-center text-xs" id="length-check">
                                <i class="fas fa-times text-red-500 mr-2"></i>
                                <span class="text-gray-500">Minimal 8 karakter</span>
                            </div>
                            <div class="flex items-center text-xs" id="complexity-check">
                                <i class="fas fa-times text-red-500 mr-2"></i>
                                <span class="text-gray-500">Mengandung angka dan huruf</span>
                            </div>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span
                                class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                placeholder="Ketik ulang password" required>
                            <button type="button" onclick="togglePassword('password_confirmation')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div id="password-match" class="mt-2 text-xs text-red-500 hidden">
                            <i class="fas fa-times mr-1"></i>Password tidak cocok
                        </div>
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role <span
                                class="text-red-500">*</span></label>
                        <select name="role"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="">Pilih Role</option>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Akun <span
                                class="text-red-500">*</span></label>
                        <select name="is_active"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="">Pilih Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Profile Summary -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <div class="text-center">
                    <div
                        class="w-24 h-24 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-plus text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Pengguna Baru</h3>
                    <p class="text-gray-600 text-sm mt-1">Data akan ditambahkan ke sistem</p>
                </div>
            </div>

            <!-- Informasi Penting -->
            <div class="bg-white rounded-2xl p-6 border border-blue-200">
                <h3 class="text-lg font-semibold text-blue-900 mb-4">Informasi Penting</h3>
                <div class="space-y-3">
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-blue-900">Data Wajib</p>
                            <p class="text-xs text-blue-700 mt-1">Field dengan tanda <span
                                    class="text-red-500">*</span> harus diisi</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-user-shield text-blue-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-blue-900">Keamanan Akun</p>
                            <p class="text-xs text-blue-700 mt-1">Password akan dienkripsi dan aman</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-envelope text-blue-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-blue-900">Verifikasi Email</p>
                            <p class="text-xs text-blue-700 mt-1">Email akan diverifikasi otomatis</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-users-cog text-blue-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-blue-900">Hak Akses</p>
                            <p class="text-xs text-blue-700 mt-1">Pilih role sesuai kebutuhan pengguna</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="bg-white rounded-2xl p-6 border border-green-200">
                <h3 class="text-lg font-semibold text-green-900 mb-4">Tips Cepat</h3>
                <div class="space-y-3">
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-lightbulb text-green-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-green-900">Role User</p>
                            <p class="text-xs text-green-700 mt-1">Untuk pengguna biasa yang hanya butuh akses dasar
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-lightbulb text-green-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-green-900">Role Admin</p>
                            <p class="text-xs text-green-700 mt-1">Untuk administrator sistem dengan akses penuh</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-lightbulb text-green-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-green-900">Profesi Spesifik</p>
                            <p class="text-xs text-green-700 mt-1">Role sesuai profesi untuk akses modul terkait</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>