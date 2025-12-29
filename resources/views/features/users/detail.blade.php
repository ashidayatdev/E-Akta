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
            <h1 class="text-2xl font-bold text-gray-900">Detail Pengguna</h1>
            <p class="text-gray-600 mt-1">Informasi lengkap data pengguna sistem</p>
        </div>
        <div class="flex items-center space-x-3">
            @if ($userDatas->id === Auth::user()->id)
                <a href="{{ route( Auth::user()->role === 'admin' ? 'admin.users.edit' : 'user.settings.edit', $userDatas->id) }}"
                    class="flex items-center space-x-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors font-medium">
                    <i class="fas fa-edit mr-2"></i>
                    <span>Edit Profile</span>
                </a>
            @else
                <a href="{{ route( Auth::user()->role === 'admin' ? 'admin.users.edit' : 'user.settings.edit', $userDatas->id) }}"
                    class="flex items-center space-x-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors font-medium">
                    <i class="fas fa-edit mr-2"></i>
                    <span>Edit Pengguna</span>
                </a>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Information -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Profile Information -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Profil</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <p class="text-gray-900">{{ $userDatas->person->first_name }} {{ $userDatas->person->last_name }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <p class="text-gray-900">{{ $userDatas->email ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                    <p class="text-gray-900">{{ $userDatas->person->phone ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    @if ($userDatas->person->gender === 'L')
                        <p class="text-gray-900">Laki-laki</p>
                    @elseif ($userDatas->person->gender === 'P')
                        <p class="text-gray-900">Perempuan</p>
                    @else
                        <p class="text-gray-900">-</p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <p class="text-gray-900">{{ $userDatas->person->birth_date ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                    <p class="text-gray-900">{{ $userDatas->person->birth_place ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Negara Asal</label>
                    <p class="text-gray-900">{{ $userDatas->person->nationality }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                    <p class="text-gray-900">{{ $userDatas->person->address ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Profesional</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <p class="text-gray-900">{{ $userDatas->role ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Profesi</label>
                    <p class="text-gray-900">{{ $userDatas->person->profession ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Instansi</label>
                    <p class="text-gray-900">{{ $userDatas->institution ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                    <p class="text-gray-900">{{ $userDatas->license_number ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Alamat -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Instansi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                    <p class="text-gray-900">{{ $userDatas->person->provinsi ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kabupaten</label>
                    <p class="text-gray-900">{{ $userDatas->person->kabupaten ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                    <p class="text-gray-900">{{ $userDatas->person->kecamatan ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelurahan</label>
                    <p class="text-gray-900">{{ $userDatas->person->kelurahan ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Wilayah</label>
                    <p class="text-gray-900">{{ $userDatas->person->kode_wilayah ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Statistik Pengajuan -->
        @if ($userDatas->role === 'user')
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik Pengajuan</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-2xl border border-blue-200">
                        <p class="text-2xl font-bold text-blue-900">{{ $countDraft ?? 0 }}</p>
                        <p class="text-sm text-blue-700 mt-1">Total Diajukan</p>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-2xl border border-green-200">
                        <p class="text-2xl font-bold text-green-900">{{ $countApproved ?? 0 }}</p>
                        <p class="text-sm text-green-700 mt-1">Disetujui</p>
                    </div>
                    <div class="text-center p-4 bg-orange-50 rounded-2xl border border-orange-200">
                        <p class="text-2xl font-bold text-orange-900">{{ $countRevision ?? 0 }}</p>
                        <p class="text-sm text-orange-700 mt-1">Revisi</p>
                    </div>
                    <div class="text-center p-4 bg-red-50 rounded-2xl border border-red-200">
                        <p class="text-2xl font-bold text-red-900">{{ $countRejected ?? 0 }} </p>
                        <p class="text-sm text-red-700 mt-1">Ditolak</p>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-gray-50 rounded-xl border border-gray-200">
                    <p class="text-sm text-gray-600 text-center">Success Rate: <span
                            class="font-medium text-green-600">{{ $successRate ?? 0 }}%</span></p>
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Profile Summary -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <div class="text-center">
                <div
                    class="w-24 h-24 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-white text-2xl font-bold">SA</span>
                </div>
                <h3 class="text-lg font-bold text-gray-900">{{ $userDatas->person->first_name }}
                    {{ $userDatas->person->last_name }}</h3>
                @if ($userDatas->role === 'admin')
                    <p class="text-gray-600 text-sm mt-1 capitalize">Admin</p>
                @else
                    <p class="text-gray-600 text-sm mt-1 capitalize">{{ $userDatas->person->profession }} -
                        {{ $userDatas->institution }}</p>
                @endif
            </div>
        </div>

        <!-- Status & Aksi -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Akun</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Terdaftar Sejak</span>
                    <span class="text-sm text-gray-900">{{ $userDatas->created_at->translatedFormat('j F Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Verifikasi Email</span>
                    @if ($userDatas->email_verified_at !== null)
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                            Terverifikasi
                        </span>
                    @else
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">
                            Belum Terverifikasi
                        </span>
                    @endif
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Status Akun</span>
                    @if ($userDatas->is_active === 1)
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                            Aktif
                        </span>
                    @else
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">
                            Non-Aktif
                        </span>
                    @endif
                </div>
            </div>


            <div class="mt-6 space-y-3">
                <button type="button" onclick="openResetPasswordModal()"
                    class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-blue-400 text-white rounded-xl hover:bg-blue-500 transition-colors font-medium">
                    <i class="fas fa-sync-alt mr-2"></i>
                    <span>Reset Password</span>
                </button>
                @if ($userDatas->id !== Auth::user()->id)
                    <button onclick="openActivateModal({{ $userDatas->id }})"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-green-400 text-white rounded-xl hover:bg-green-500 transition-colors font-medium">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>Aktifkan Akun</span>
                    </button>
                    <!-- Modal Activate -->
                    <div id="activateModal"
                        class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
                        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
                            <!-- Header -->
                            <div class="p-6 border-b border-gray-100">
                                <div class="flex items-start space-x-3">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-user-check text-blue-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-semibold text-gray-800 mb-1">
                                            Aktifkan Pengguna
                                        </h2>
                                        <p class="text-sm text-gray-600">
                                            <span class="font-medium">{{ $userDatas->person->first_name }}
                                                {{ $userDatas->person->last_name }}</span>
                                            akan diaktifkan kembali.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Form -->
                            <form id="activateForm"
                                action="{{ route('admin.users.change-activate', $userDatas->id) }}" method="POST"
                                class="p-6">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_active" value="1">

                                <!-- Confirmation Message -->
                                <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                                    <div class="flex items-center text-blue-700">
                                        <i class="fas fa-info-circle mr-3"></i>
                                        <p class="text-sm">
                                            Pengguna akan dapat login kembali dan mengakses sistem.
                                        </p>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="flex justify-end space-x-3">
                                    <button type="button" onclick="closeActivateModal()"
                                        class="cursor-pointer px-5 py-2.5 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-200 focus:ring-offset-1">
                                        <i class="fas fa-times mr-2"></i>Batal
                                    </button>

                                    <button type="submit"
                                        class="cursor-pointer px-5 py-2.5 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 shadow-sm hover:shadow">
                                        <i class="fas fa-check-circle mr-2"></i>Aktifkan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <button onclick="openNonActivateModal({{ $userDatas->id }})"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-red-400 text-white rounded-xl hover:bg-red-500 transition-colors font-medium">
                        <i class="fas fa-ban mr-2"></i>
                        <span>Nonaktifkan</span>
                    </button>
                    <!-- Modal NonActivate -->
                    <div id="nonActivateModal"
                        class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
                        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
                            <!-- Header -->
                            <div class="p-6 border-b border-gray-100">
                                <div class="flex items-start space-x-4">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-user-slash text-amber-500 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h2 class="text-xl font-bold text-gray-800 mb-1">
                                            Nonaktifkan Pengguna
                                        </h2>
                                        <div class="flex items-center text-sm text-gray-600 space-x-4">
                                            <span>
                                                <i class="fas fa-user mr-1 text-gray-400"></i>
                                                {{ $userDatas->person->first_name }}
                                                {{ $userDatas->person->last_name }}
                                            </span>
                                        </div>
                                    </div>
                                    <button onclick="closeNonActivateModal()"
                                        class="text-gray-400 hover:text-gray-600 transition-colors">
                                        <i class="fas fa-times text-lg"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Form -->
                            <form id="nonActivateForm"
                                action="{{ route('admin.users.change-activate', $userDatas->id) }}" method="POST"
                                class="p-6 space-y-6">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_active" value="0">

                                <!-- Warning Message -->
                                <div class="p-4 bg-amber-50 border border-amber-100 rounded-xl">
                                    <div class="flex items-start">
                                        <i class="fas fa-exclamation-triangle text-amber-500 mt-0.5 mr-3"></i>
                                        <div class="flex-1">
                                            <p class="text-sm text-amber-800 font-medium mb-1">Perhatian!</p>
                                            <p class="text-xs text-amber-700">
                                                Pengguna tidak akan dapat login dan mengakses sistem setelah
                                                dinonaktifkan.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Textarea -->
                                <div class="space-y-3">
                                    <div>
                                        <label for="non_active_reason"
                                            class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-edit mr-1 text-gray-400"></i>
                                            Alasan Penonaktifan
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <textarea id="non_active_reason" name="non_active_reason" rows="5"
                                            placeholder="Contoh: Pengguna melanggar ketentuan, tidak aktif lebih dari 6 bulan, atau permintaan sendiri..."
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all duration-200 resize-y min-h-[140px] placeholder-gray-400 text-gray-700 bg-white shadow-sm"
                                            required></textarea>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-xs text-gray-500">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Alasan akan tercatat di riwayat sistem
                                        </p>
                                        <span class="text-xs text-gray-400">Wajib diisi</span>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-100">
                                    <button type="button" onclick="closeNonActivateModal()"
                                        class="cursor-pointer px-5 py-2.5 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-200 focus:ring-offset-1">
                                        <i class="fas fa-times mr-2"></i>Batal
                                    </button>

                                    <button type="submit"
                                        class="cursor-pointer px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-1 shadow-sm hover:shadow">
                                        <i class="fas fa-user-slash mr-2"></i>Nonaktifkan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Informasi Kontak -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kontak</h3>
            <div class="space-y-3">
                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-xl">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-envelope text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Email</p>
                        <p class="text-xs text-gray-500">{{ $userDatas->email }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-xl">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-phone text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Telepon</p>
                        <p class="text-xs text-gray-500">{{ $userDatas->person->phone ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-xl">
                    <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Lokasi</p>
                        <p class="text-xs text-gray-500">{{ $userDatas->person->address ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Reset Password Modal -->
<div id="resetPasswordModal"
    class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden">
        <!-- Icon Header -->
        <div class="p-8 text-center bg-gradient-to-br from-orange-50 to-amber-50">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                <i class="fas fa-key text-orange-500 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Reset Password</h3>
            <p class="text-gray-600 text-sm">
                {{ $userDatas->person->first_name }} {{ $userDatas->person->last_name }}
            </p>
        </div>

        <!-- Form -->
        <form action="{{ route( Auth::user()->role === 'admin' ? 'admin.users.reset-password' : 'user.settings.reset-password', $userDatas->id) }}" method="POST"
            class="p-6 space-y-5">
            @csrf

            <!-- Password Fields -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-2">Password Baru</label>
                    <input type="password" name="password" required minlength="8"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-200"
                        placeholder="••••••••">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-2">Konfirmasi</label>
                    <input type="password" name="password_confirmation" required minlength="8"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-200"
                        placeholder="••••••••">
                </div>
            </div>

            <!-- Buttons -->
            <div class="grid grid-cols-2 gap-3 pt-4">
                <button type="button" onclick="closeResetPasswordModal()"
                    class="cursor-pointer py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-xl font-medium transition-colors">
                    Batal
                </button>

                <button type="submit"
                    class="cursor-pointer py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-xl font-medium transition-colors shadow hover:shadow-md">
                    <i class="fas fa-redo mr-2"></i>Reset
                </button>
            </div>
        </form>
    </div>
</div>
