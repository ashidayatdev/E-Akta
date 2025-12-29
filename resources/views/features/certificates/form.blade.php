@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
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

<form action="{{ route(Auth::user()->role === 'admin' ? 'admin.certificates.store' : 'user.certificates.store') }}"
    method="POST" enctype="multipart/form-data" id="aktaForm">
    @csrf
    <!-- Breadcrumb -->
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Buat Akta Baru</h1>
                <p class="text-gray-600 mt-1">Input data kelahiran untuk pembuatan akta</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates') }}"
                    class="cursor-pointer flex items-center space-x-2 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <span>Kembali</span>
                </a>
                <button type="submit" name="action" value="submit"
                    class="cursor-pointer flex items-center space-x-2 px-4 py-2.5 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 font-medium">
                    <i class="fas fa-check text-sm"></i>
                    <span>Submit Akta</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Progress Steps -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200 mb-6">
        <div class="flex items-center justify-between">
            @foreach (['Data Bayi', 'Data Orang Tua', 'Data Saksi', 'Data Kelahiran', 'Dokumen'] as $index => $step)
                <div class="flex items-center {{ $index < 4 ? 'flex-1' : '' }}">
                    <div
                        class="flex items-center justify-center w-8 h-8 rounded-full {{ $index == 0 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600' }} font-medium text-sm">
                        {{ $index + 1 }}
                    </div>
                    <span class="ml-3 text-sm font-medium {{ $index == 0 ? 'text-blue-600' : 'text-gray-500' }}">
                        {{ $step }}
                    </span>
                    @if ($index < 4)
                        <div class="flex-1 h-0.5 bg-gray-200 ml-3"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Data Bayi -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Bayi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap Bayi <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="baby_full_name" value="{{ old('baby_full_name') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Masukkan nama lengkap bayi" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin <span
                                class="text-red-500">*</span></label>
                        <select name="gender"
                            class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tempat dilahirkan<span
                                class="text-red-500">*</span></label>
                        <select name="birth_place_type"
                            class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="">Pilih Jenis Lokasi Kelahiran</option>
                            <option value="RS" {{ old('birth_place_type') == 'RS' ? 'selected' : '' }}>Rumah Sakit
                            </option>
                            <option value="PUSKESMAS" {{ old('birth_place_type') == 'PUSKESMAS' ? 'selected' : '' }}>
                                Puskesmas</option>
                            <option value="KLINIK" {{ old('birth_place_type') == 'KLINIK' ? 'selected' : '' }}>Klinik
                            </option>
                            <option value="RUMAH" {{ old('birth_place_type') == 'RUMAH' ? 'selected' : '' }}>Rumah
                            </option>
                            <option value="LAINNYA" {{ old('birth_place_type') == 'LAINNYA' ? 'selected' : '' }}>
                                Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="birth_place" value="{{ old('birth_place') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Tempat kelahiran" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Lahir <span
                                class="text-red-500">*</span></label>
                        <input type="time" name="birth_time" value="{{ old('birth_time') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kelahiran Ke- <span
                                class="text-red-500">*</span></label>
                        <input type="number" min="1" name="birth_order" value="{{ old('birth_order', 1) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="1" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Berat Bayi (kg) <span
                                class="text-red-500">*</span></label>
                        <input type="number" step="0.1" name="baby_weight" value="{{ old('baby_weight') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="3.2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Panjang Bayi (cm) <span
                                class="text-red-500">*</span></label>
                        <input type="number" name="baby_length" value="{{ old('baby_length') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="48" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelahiran <span
                                class="text-red-500">*</span></label>
                        <select name="birth_type"
                            class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="">Pilih Jenis Kelahiran</option>
                            <option value="TUNGGAL" {{ old('birth_type') == 'TUNGGAL' ? 'selected' : '' }}>Tunggal
                            </option>
                            <option value="KEMBAR_2" {{ old('birth_type') == 'KEMBAR_2' ? 'selected' : '' }}>Kembar 2
                            </option>
                            <option value="KEMBAR_3" {{ old('birth_type') == 'KEMBAR_3' ? 'selected' : '' }}>Kembar 3
                            </option>
                            <option value="LAINNYA" {{ old('birth_type') == 'LAINNYA' ? 'selected' : '' }}>Lainnya
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Penolong Kelahiran <span
                                class="text-red-500">*</span></label>
                        <select name="birth_assistant"
                            class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            required>
                            <option value="">Pilih Penolong</option>
                            <option value="DOKTER" {{ old('birth_assistant') == 'DOKTER' ? 'selected' : '' }}>Dokter
                            </option>
                            <option value="BIDAN" {{ old('birth_assistant') == 'BIDAN' ? 'selected' : '' }}>Bidan
                            </option>
                            <option value="LAINNYA" {{ old('birth_assistant') == 'LAINNYA' ? 'selected' : '' }}>
                                Lainnya</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Data Orang Tua -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Orang Tua</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Ayah -->
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-male text-blue-600 mr-2"></i>
                            Data Ayah
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIK Ayah <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="father_nik" id="father_nik"
                                    value="{{ old('father_nik') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="16 digit NIK" pattern="[0-9]{16}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap Ayah <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="father_full_name" id="father_full_name"
                                    value="{{ old('father_full_name') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Nama lengkap ayah" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kewarganegaraan Ayah <span
                                        class="text-red-500">*</span></label>
                                <select name="father_nationality" id="father_nationality"
                                    class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    required>
                                    <option value="WNI" {{ old('father_nationality') == 'WNI' ? 'selected' : '' }}>
                                        WNI</option>
                                    <option value="WNA" {{ old('father_nationality') == 'WNA' ? 'selected' : '' }}>
                                        WNA</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Orang Tua<span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="email_parent" value="{{ old('email_parent') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Masukkan email orang tua" required>
                            </div>
                        </div>
                    </div>

                    <!-- Ibu -->
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-female text-pink-600 mr-2"></i>
                            Data Ibu
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIK Ibu <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="mother_nik" id="mother_nik"
                                    value="{{ old('mother_nik') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="16 digit NIK" pattern="[0-9]{16}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap Ibu <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="mother_full_name" id="mother_full_name"
                                    value="{{ old('mother_full_name') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Nama lengkap ibu" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kewarganegaraan Ibu <span
                                        class="text-red-500">*</span></label>
                                <select name="mother_nationality" id="mother_nationality"
                                    class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    required>
                                    <option value="WNI" {{ old('mother_nationality') == 'WNI' ? 'selected' : '' }}>
                                        WNI</option>
                                    <option value="WNA" {{ old('mother_nationality') == 'WNA' ? 'selected' : '' }}>
                                        WNA</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon Orang
                                    Tua<span class="text-red-500">*</span></label>
                                <input type="text" name="phone_parent" value="{{ old('phone_parent') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Masukkan nomor telepon orang tua" required>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 w-full lg:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Kelahiran & Alamat</h3>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap Orang Tua <span
                                class="text-red-500">*</span></label>
                        <textarea rows="3" name="address"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            placeholder="Alamat lengkap tempat tinggal orang tua" required>{{ old('address') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Data Saksi & Pelapor -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Saksi & Pelapor</h3>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Saksi 1 -->
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-user text-blue-600 mr-2"></i>
                            Saksi 1
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIK <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="witness1_nik" id="witness1_nik"
                                    value="{{ old('witness1_nik') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="16 digit NIK" pattern="[0-9]{16}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="witness1_full_name" id="witness1_full_name"
                                    value="{{ old('witness1_full_name') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Nama lengkap saksi 1" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kewarganegaraan <span
                                        class="text-red-500">*</span></label>
                                <select name="witness1_nationality" id="witness1_nationality"
                                    class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    required>
                                    <option value="WNI"
                                        {{ old('witness1_nationality') == 'WNI' ? 'selected' : '' }}>WNI</option>
                                    <option value="WNA"
                                        {{ old('witness1_nationality') == 'WNA' ? 'selected' : '' }}>WNA</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Saksi 2 -->
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-user text-blue-600 mr-2"></i>
                            Saksi 2
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIK <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="witness2_nik" id="witness2_nik"
                                    value="{{ old('witness2_nik') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="16 digit NIK" pattern="[0-9]{16}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="witness2_full_name" id="witness2_full_name"
                                    value="{{ old('witness2_full_name') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Nama lengkap saksi 2" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kewarganegaraan <span
                                        class="text-red-500">*</span></label>
                                <select name="witness2_nationality" id="witness2_nationality"
                                    class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    required>
                                    <option value="WNI"
                                        {{ old('witness2_nationality') == 'WNI' ? 'selected' : '' }}>WNI</option>
                                    <option value="WNA"
                                        {{ old('witness2_nationality') == 'WNA' ? 'selected' : '' }}>WNA</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Pelapor -->
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-user-check text-green-600 mr-2"></i>
                            Pelapor
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIK <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="reporter_nik" id="reporter_nik"
                                    value="{{ old('reporter_nik') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="16 digit NIK" pattern="[0-9]{16}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="reporter_full_name" id="reporter_full_name"
                                    value="{{ old('reporter_full_name') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Nama lengkap pelapor" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kewarganegaraan <span
                                        class="text-red-500">*</span></label>
                                <select name="reporter_nationality" id="reporter_nationality"
                                    class="cursor-pointer w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    required>
                                    <option value="WNI"
                                        {{ old('reporter_nationality') == 'WNI' ? 'selected' : '' }}>WNI</option>
                                    <option value="WNA"
                                        {{ old('reporter_nationality') == 'WNA' ? 'selected' : '' }}>WNA</option>
                                </select>
                            </div>

                            <!-- Checkbox untuk otomatis isi dari data ayah -->
                            <div class="flex items-center mt-2">
                                <input type="checkbox" id="auto_fill_reporter"
                                    class="cursor-pointer w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                <label for="auto_fill_reporter" class="ml-2 text-sm text-gray-600">
                                    Isi otomatis dari data ayah
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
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
                        <i class="fas fa-clock text-blue-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-blue-900">Proses Verifikasi</p>
                            <p class="text-xs text-blue-700 mt-1">Akta akan diverifikasi dalam 1-2 hari kerja</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-shield-alt text-blue-500 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-medium text-blue-900">Keamanan Data</p>
                            <p class="text-xs text-blue-700 mt-1">Data Anda dilindungi dan aman</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dokumen Upload -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload Dokumen</h3>
                <p class="text-sm text-gray-600 mb-4">Unggah dokumen dalam format JPEG/JPG (maks. 5MB per file)</p>

                <div class="space-y-4">
                    <!-- Surat Keterangan Lahir -->
                    <div class="border border-gray-200 rounded-xl p-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file-medical text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Surat Keterangan Lahir<span
                                            class="text-red-500">*</span></p>
                                    <p class="text-xs text-gray-500">Format: JPEG/JPG (Maks. 5MB)</p>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="surat_keterangan_lahir" name="surat_keterangan_lahir"
                            class="hidden" accept=".jpg,.jpeg" required>
                        <button type="button" onclick="document.getElementById('surat_keterangan_lahir').click()"
                            class="cursor-pointer w-full px-3 py-2 border border-dashed border-gray-300 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200 text-sm">
                            <i class="fas fa-cloud-upload-alt mr-2"></i>
                            <span id="surat_keterangan_lahir_label">Pilih File</span>
                        </button>
                        <p id="surat_keterangan_lahir_name" class="text-xs text-green-600 mt-1 hidden"></p>
                        <p id="surat_keterangan_lahir_error" class="text-xs text-red-600 mt-1 hidden"></p>
                    </div>

                    <!-- KTP Ayah -->
                    <div class="border border-gray-200 rounded-xl p-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-id-card text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">KTP Orang Tua<span
                                            class="text-red-500">*</span></p>
                                    <p class="text-xs text-gray-500">Format: JPEG/JPG (Maks. 5MB)</p>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="ktp_parent" name="ktp_parent" class="hidden" accept=".jpg,.jpeg"
                            required>
                        <button type="button" onclick="document.getElementById('ktp_parent').click()"
                            class="cursor-pointer w-full px-3 py-2 border border-dashed border-gray-300 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200 text-sm">
                            <i class="fas fa-cloud-upload-alt mr-2"></i>
                            <span id="ktp_parent_label">Pilih File</span>
                        </button>
                        <p id="ktp_parent_name" class="text-xs text-green-600 mt-1 hidden"></p>
                        <p id="ktp_parent_error" class="text-xs text-red-600 mt-1 hidden"></p>
                    </div>

                    <!-- KTP Saksi -->
                    <div class="border border-gray-200 rounded-xl p-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-id-card text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">KTP Saksi<span class="text-red-500">*</span>
                                    </p>
                                    <p class="text-xs text-gray-500">Format: JPEG/JPG (Maks. 5MB)</p>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="ktp_witness" name="ktp_witness" class="hidden"
                            accept=".jpg,.jpeg" required>
                        <button type="button" onclick="document.getElementById('ktp_witness').click()"
                            class="cursor-pointer w-full px-3 py-2 border border-dashed border-gray-300 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200 text-sm">
                            <i class="fas fa-cloud-upload-alt mr-2"></i>
                            <span id="ktp_witness_label">Pilih File</span>
                        </button>
                        <p id="ktp_witness_name" class="text-xs text-green-600 mt-1 hidden"></p>
                        <p id="ktp_witness_error" class="text-xs text-red-600 mt-1 hidden"></p>
                    </div>

                    <!-- Kartu Keluarga -->
                    <div class="border border-gray-200 rounded-xl p-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-home text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Kartu Keluarga<span
                                            class="text-red-500">*</span></p>
                                    <p class="text-xs text-gray-500">Format: JPEG/JPG (Maks. 5MB)</p>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="kartu_keluarga" name="kartu_keluarga" class="hidden"
                            accept=".jpg,.jpeg" required>
                        <button type="button" onclick="document.getElementById('kartu_keluarga').click()"
                            class="cursor-pointer w-full px-3 py-2 border border-dashed border-gray-300 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200 text-sm">
                            <i class="fas fa-cloud-upload-alt mr-2"></i>
                            <span id="kartu_keluarga_label">Pilih File</span>
                        </button>
                        <p id="kartu_keluarga_name" class="text-xs text-green-600 mt-1 hidden"></p>
                        <p id="kartu_keluarga_error" class="text-xs text-red-600 mt-1 hidden"></p>
                    </div>

                    <!-- Buku Nikah Halaman Pertama -->
                    <div class="border border-gray-200 rounded-xl p-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center mb-2">
                            <div class="flex items-center space-x-3 flex-1">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-heart text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Buku Nikah (Lembar Pertama)<span
                                            class="text-red-500">*</span></p>
                                    <p class="text-xs text-gray-500">Format: JPEG/JPG (Maks. 5MB)</p>
                                </div>
                            </div>
                            <button type="button"
                                onclick="showDocumentExample('Contoh Buku Nikah - Lembar Pertama', '{{ asset('images/examples/buku_nikah_lembar_pertama.png') }}')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700 transition-colors p-2 rounded-lg hover:bg-blue-50"
                                title="Lihat Contoh Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <input type="file" id="buku_nikah_1" name="buku_nikah_1" class="hidden"
                            accept=".jpg,.jpeg" required>
                        <button type="button" onclick="document.getElementById('buku_nikah_1').click()"
                            class="cursor-pointer w-full px-3 py-2 border border-dashed border-gray-300 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200 text-sm">
                            <i class="fas fa-cloud-upload-alt mr-2"></i>
                            <span id="buku_nikah_1_label">Pilih File</span>
                        </button>
                        <p id="buku_nikah_1_name" class="text-xs text-green-600 mt-1 hidden"></p>
                        <p id="buku_nikah_1_error" class="text-xs text-red-600 mt-1 hidden"></p>
                    </div>

                    <!-- Buku Nikah Halaman Kedua -->
                    <div class="border border-gray-200 rounded-xl p-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center mb-2">
                            <div class="flex items-center space-x-3 flex-1">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-heart text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Buku Nikah (Lembar Kedua)<span
                                            class="text-red-500">*</span></p>
                                    <p class="text-xs text-gray-500">Format: JPEG/JPG (Maks. 5MB)</p>
                                </div>
                            </div>
                            <button type="button"
                                onclick="showDocumentExample('Contoh Buku Nikah - Lembar Kedua', '{{ asset('images/examples/buku_nikah_lembar_kedua.png') }}')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700 transition-colors p-2 rounded-lg hover:bg-blue-50"
                                title="Lihat Contoh Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <input type="file" id="buku_nikah_2" name="buku_nikah_2" class="hidden"
                            accept=".jpg,.jpeg" required>
                        <button type="button" onclick="document.getElementById('buku_nikah_2').click()"
                            class="cursor-pointer w-full px-3 py-2 border border-dashed border-gray-300 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200 text-sm">
                            <i class="fas fa-cloud-upload-alt mr-2"></i>
                            <span id="buku_nikah_2_label">Pilih File</span>
                        </button>
                        <p id="buku_nikah_2_name" class="text-xs text-green-600 mt-1 hidden"></p>
                        <p id="buku_nikah_2_error" class="text-xs text-red-600 mt-1 hidden"></p>
                    </div>

                    <!-- Dokumen Lainnya -->
                    <div class="border border-gray-200 rounded-xl p-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file-alt text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Dokumen Lainnya (Opsional)</p>
                                    <p class="text-xs text-gray-500">Format: JPEG/JPG (Maks. 5MB)</p>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="dokumen_lainnya" name="dokumen_lainnya" class="hidden"
                            accept=".jpg,.jpeg">
                        <button type="button" onclick="document.getElementById('dokumen_lainnya').click()"
                            class="cursor-pointer w-full px-3 py-2 border border-dashed border-gray-300 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200 text-sm">
                            <i class="fas fa-cloud-upload-alt mr-2"></i>
                            <span id="dokumen_lainnya_label">Pilih File</span>
                        </button>
                        <p id="dokumen_lainnya_name" class="text-xs text-green-600 mt-1 hidden"></p>
                        <p id="dokumen_lainnya_error" class="text-xs text-red-600 mt-1 hidden"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<!-- Modal untuk Menampilkan Dokumen -->
<div id="documentModal" class="hidden fixed inset-0 bg-white/75 backdrop-blur-xl z-50 h-full">
    <div class="w-full h-full flex flex-col">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200/50 bg-white/90">
            <h3 id="documentModalTitle" class="text-xl font-semibold text-gray-900">Dokumen</h3>
            <div class="flex items-center space-x-4">
                <!-- Download Button -->
                <a id="downloadDocumentBtn" href="#" download
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center space-x-2">
                    <i class="fas fa-download"></i>
                    <span>Download</span>
                </a>
                <!-- Close Button -->
                <button onclick="window.closeDocumentModal()"
                    class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Content - Full Screen -->
        <div class="flex-1 overflow-auto bg-transparent">
            <div id="documentContent" class="h-full flex items-center justify-center p-4">
                <!-- Konten dokumen akan dimuat di sini -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Loaded - Starting NIK Auto-fill System');

            // ============================================
            // DEKLARASI VARIABEL DAN FUNGSI
            // ============================================

            // Fungsi untuk menampilkan pesan dengan tombol edit
            function showNikMessage(message, type, targetElement, allowEdit = false, nik = '', personData = null) {
                if (!targetElement) return;

                const messageId = 'nik-message-' + targetElement.id;
                const existingMessage = document.getElementById(messageId);
                if (existingMessage) existingMessage.remove();

                const messageDiv = document.createElement('div');
                messageDiv.id = messageId;
                messageDiv.className = `mt-1 p-2 text-xs rounded-lg ${
                type === 'success' ? 'bg-green-50 text-green-700 border border-green-200' : 
                type === 'info' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 
                'bg-red-50 text-red-700 border border-red-200'
            }`;

                let messageHtml = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'info' ? 'info-circle' : 'exclamation-triangle'} mr-1"></i>
                ${message}
            `;

                if (allowEdit && personData) {
                    messageHtml += `
                    <div class="mt-2">
                        <button type="button" class="edit-name-btn text-blue-600 hover:text-blue-800 text-xs font-medium" 
                                data-nik="${nik}" 
                                data-old-name="${personData.full_name}"
                                data-field-id="${targetElement.id}">
                            <i class="fas fa-edit mr-1"></i>Perbarui nama jika ada perubahan
                        </button>
                        <button type="button" class="keep-old-btn text-gray-600 hover:text-gray-800 text-xs font-medium ml-3" 
                                data-field-id="${targetElement.id}">
                            <i class="fas fa-check mr-1"></i>Gunakan nama lama
                        </button>
                    </div>
                `;
                }

                messageDiv.innerHTML = messageHtml;

                const parent = targetElement.parentNode;
                if (parent) {
                    parent.appendChild(messageDiv);

                    // Tambahkan event listener untuk tombol edit
                    if (allowEdit) {
                        const editBtn = messageDiv.querySelector('.edit-name-btn');
                        const keepBtn = messageDiv.querySelector('.keep-old-btn');

                        if (editBtn) {
                            editBtn.addEventListener('click', function() {
                                const fieldId = this.getAttribute('data-field-id');
                                const nameInput = document.getElementById(fieldId);

                                if (nameInput) {
                                    // Kosongkan value untuk diedit
                                    nameInput.value = '';
                                    nameInput.placeholder = 'Edit nama disini...';
                                    nameInput.focus();
                                    nameInput.classList.remove('bg-green-50', 'border-green-500');
                                    nameInput.classList.add('bg-yellow-50', 'border-yellow-500');

                                    // Update pesan
                                    const editMessage = document.createElement('div');
                                    editMessage.className =
                                        'mt-1 p-2 text-xs bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-lg';
                                    editMessage.innerHTML = `
                                    <i class="fas fa-edit mr-1"></i>
                                    Silakan edit nama. NIK ${nik} akan diperbarui dengan nama baru.
                                `;

                                    // Ganti pesan lama
                                    messageDiv.replaceWith(editMessage);

                                    // Auto-hide pesan setelah 5 detik
                                    setTimeout(() => {
                                        if (editMessage.parentNode) editMessage.remove();
                                    }, 5000);
                                }
                            });
                        }

                        if (keepBtn) {
                            keepBtn.addEventListener('click', function() {
                                const fieldId = this.getAttribute('data-field-id');
                                const nameInput = document.getElementById(fieldId);

                                if (nameInput && personData) {
                                    // Pastikan nama tetap sesuai database
                                    nameInput.value = personData.full_name;
                                    nameInput.classList.add('bg-green-50', 'border-green-500');

                                    // Hapus pesan
                                    messageDiv.remove();

                                    // Tampilkan konfirmasi
                                    const confirmDiv = document.createElement('div');
                                    confirmDiv.className =
                                        'mt-1 p-2 text-xs bg-green-50 text-green-700 border border-green-200 rounded-lg';
                                    confirmDiv.innerHTML = `
                                    <i class="fas fa-check mr-1"></i>
                                    Menggunakan nama: ${personData.full_name}
                                `;
                                    parent.appendChild(confirmDiv);

                                    setTimeout(() => confirmDiv.remove(), 3000);
                                }
                            });
                        }
                    }

                    // Auto-hide setelah beberapa detik
                    if (type !== 'success') {
                        setTimeout(() => {
                            if (messageDiv.parentNode) messageDiv.remove();
                        }, 5000);
                    }
                }
            }

            // Fungsi untuk check NIK via AJAX
            function checkNik(nik, type, nameInputId, nationalitySelectId) {
                if (nik.length !== 16) return;

                console.log(`Checking NIK: ${nik} for type: ${type}`);

                const nameInput = document.getElementById(nameInputId);
                if (!nameInput) {
                    console.error(`Element ${nameInputId} not found`);
                    return;
                }

                // Simpan nilai nama yang sedang diinput (jika ada)
                const currentNameValue = nameInput.value.trim();

                // Tampilkan loading
                nameInput.disabled = true;
                nameInput.placeholder = 'Memeriksa NIK...';
                nameInput.classList.add('bg-yellow-50');

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (!csrfToken) {
                    console.error('CSRF token not found');
                    nameInput.disabled = false;
                    nameInput.placeholder = '';
                    nameInput.classList.remove('bg-yellow-50');
                    return;
                }

                const userRole = "{{ auth()->user()->role ?? '' }}";

                const url = userRole === 'admin' ?
                    '/admin/check-nik' :
                    '/user/check-nik';

                fetch( url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            nik: nik,
                            type: type
                        })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                        return response.json();
                    })
                    .then(data => {
                        console.log('API Response:', data);

                        if (data.exists && data.person) {
                            // Cek apakah nama sudah diubah manual
                            if (currentNameValue && currentNameValue !== data.person.full_name) {
                                // User sudah mengubah nama manual
                                nameInput.value = currentNameValue;
                                nameInput.classList.add('bg-yellow-50', 'border-yellow-500');
                                showNikMessage(
                                    `Data ditemukan: ${data.person.full_name}. Anda mengubah nama menjadi: ${currentNameValue}`,
                                    'warning',
                                    nameInput,
                                    true,
                                    nik,
                                    data.person
                                );
                            } else {
                                // Auto-fill nama dari database
                                nameInput.value = data.person.full_name || '';
                                nameInput.classList.add('bg-green-50', 'border-green-500');

                                // Tampilkan pesan dengan opsi edit
                                showNikMessage(
                                    `Data ditemukan: ${data.person.full_name}`,
                                    'success',
                                    nameInput,
                                    true,
                                    nik,
                                    data.person
                                );
                            }

                            // Auto-fill kewarganegaraan
                            if (nationalitySelectId && data.person.nationality) {
                                let nationalitySelect = document.getElementById(nationalitySelectId);
                                if (!nationalitySelect) {
                                    nationalitySelect = document.querySelector(
                                        `select[name="${nationalitySelectId}"]`);
                                }

                                if (nationalitySelect) {
                                    nationalitySelect.value = data.person.nationality;
                                    nationalitySelect.classList.add('bg-green-50', 'border-green-500');
                                }
                            }
                        } else {
                            nameInput.classList.add('bg-blue-50', 'border-blue-500');
                            showNikMessage(data.message || 'NIK belum terdaftar, silakan isi data lengkap',
                                'info', nameInput);
                        }
                    })
                    .catch(error => {
                        console.error('Error checking NIK:', error);
                        nameInput.value = currentNameValue; // Kembalikan nilai yang diinput
                        showNikMessage('Error memeriksa NIK: ' + error.message, 'error', nameInput);
                    })
                    .finally(() => {
                        nameInput.disabled = false;
                        nameInput.placeholder = '';
                        nameInput.classList.remove('bg-yellow-50');
                    });
            }

            // ============================================
            // SETUP UNTUK SETIAP INPUT NIK
            // ============================================

            const fieldConfigs = [{
                    nikInputId: 'father_nik',
                    nameInputId: 'father_full_name',
                    nationalitySelectId: 'father_nationality',
                    type: 'father'
                },
                {
                    nikInputId: 'mother_nik',
                    nameInputId: 'mother_full_name',
                    nationalitySelectId: 'mother_nationality',
                    type: 'mother'
                },
                {
                    nikInputId: 'witness1_nik',
                    nameInputId: 'witness1_full_name',
                    nationalitySelectId: 'witness1_nationality',
                    type: 'witness1'
                },
                {
                    nikInputId: 'witness2_nik',
                    nameInputId: 'witness2_full_name',
                    nationalitySelectId: 'witness2_nationality',
                    type: 'witness2'
                },
                {
                    nikInputId: 'reporter_nik',
                    nameInputId: 'reporter_full_name',
                    nationalitySelectId: 'reporter_nationality',
                    type: 'reporter'
                }
            ];

            // Setup setiap field
            fieldConfigs.forEach(config => {
                const nikInput = document.getElementById(config.nikInputId);

                if (!nikInput) {
                    console.warn(`Input element ${config.nikInputId} not found, skipping...`);
                    return;
                }

                console.log(`Setting up NIK auto-fill for: ${config.nikInputId}`);

                let debounceTimer;

                // Event listener untuk input NIK
                nikInput.addEventListener('input', function() {
                    clearTimeout(debounceTimer);

                    this.value = this.value.replace(/\D/g, '').slice(0, 16);

                    // Reset style pada nama input
                    const nameInput = document.getElementById(config.nameInputId);
                    if (nameInput) {
                        nameInput.classList.remove(
                            'bg-green-50', 'bg-blue-50', 'bg-yellow-50',
                            'border-green-500', 'border-blue-500', 'border-yellow-500'
                        );
                    }

                    if (this.value.length === 16) {
                        debounceTimer = setTimeout(() => {
                            checkNik(
                                this.value,
                                config.type,
                                config.nameInputId,
                                config.nationalitySelectId
                            );
                        }, 800);
                    }
                });

                // Event listener untuk blur
                nikInput.addEventListener('blur', function() {
                    clearTimeout(debounceTimer);
                    if (this.value.length === 16) {
                        checkNik(
                            this.value,
                            config.type,
                            config.nameInputId,
                            config.nationalitySelectId
                        );
                    }
                });

                // Event listener untuk nama input (untuk tracking perubahan)
                const nameInput = document.getElementById(config.nameInputId);
                if (nameInput) {
                    let originalName = nameInput.value;

                    nameInput.addEventListener('focus', function() {
                        originalName = this.value; // Simpan nilai awal
                    });

                    nameInput.addEventListener('input', function() {
                        // Jika user edit manual, beri tanda warna kuning
                        if (this.value.trim() !== originalName) {
                            this.classList.remove('bg-green-50', 'border-green-500');
                            this.classList.add('bg-yellow-50', 'border-yellow-500');
                        } else {
                            this.classList.remove('bg-yellow-50', 'border-yellow-500');
                            this.classList.add('bg-green-50', 'border-green-500');
                        }

                        // Hapus pesan NIK jika ada
                        const messageId = 'nik-message-' + this.id;
                        const messageDiv = document.getElementById(messageId);
                        if (messageDiv) messageDiv.remove();
                    });
                }

                // Check NIK yang sudah ada di form
                if (nikInput.value && nikInput.value.length === 16) {
                    setTimeout(() => {
                        checkNik(
                            nikInput.value,
                            config.type,
                            config.nameInputId,
                            config.nationalitySelectId
                        );
                    }, 1000);
                }
            });

            // ============================================
            // OTOMATIS ISI PELAPOR DARI DATA AYAH/IBU
            // ============================================

            const reporterTypeRadios = document.querySelectorAll('input[name="reporter_type"]');
            const manualReporterFields = document.getElementById('manual_reporter_fields');

            function updateReporterFields() {
                const selectedType = document.querySelector('input[name="reporter_type"]:checked')?.value;

                if (selectedType === 'father') {
                    manualReporterFields?.classList.add('hidden');
                    // Auto-fill dari ayah
                    const fatherName = document.getElementById('father_full_name')?.value;
                    const fatherNik = document.getElementById('father_nik')?.value;
                    const fatherNationality = document.querySelector('select[name="father_nationality"]')?.value;

                    document.getElementById('reporter_full_name').value = fatherName || '';
                    document.getElementById('reporter_nik').value = fatherNik || '';
                    document.getElementById('reporter_nationality').value = fatherNationality || '';

                } else if (selectedType === 'mother') {
                    manualReporterFields?.classList.add('hidden');
                    // Auto-fill dari ibu
                    const motherName = document.getElementById('mother_full_name')?.value;
                    const motherNik = document.getElementById('mother_nik')?.value;
                    const motherNationality = document.querySelector('select[name="mother_nationality"]')?.value;

                    document.getElementById('reporter_full_name').value = motherName || '';
                    document.getElementById('reporter_nik').value = motherNik || '';
                    document.getElementById('reporter_nationality').value = motherNationality || '';

                } else if (selectedType === 'other') {
                    manualReporterFields?.classList.remove('hidden');
                    // Kosongkan field
                    document.getElementById('reporter_full_name').value = '';
                    document.getElementById('reporter_nik').value = '';
                    document.getElementById('reporter_nationality').value = '';
                }
            }

            // Event listeners untuk radio buttons
            reporterTypeRadios?.forEach(radio => {
                radio.addEventListener('change', updateReporterFields);
            });

            // Auto-update saat data ayah/ibu berubah
            const fatherNameInput = document.getElementById('father_full_name');
            const fatherNikInput = document.getElementById('father_nik');
            const fatherNationalitySelect = document.querySelector('select[name="father_nationality"]');

            const motherNameInput = document.getElementById('mother_full_name');
            const motherNikInput = document.getElementById('mother_nik');
            const motherNationalitySelect = document.querySelector('select[name="mother_nationality"]');

            // Update saat data ayah berubah
            [fatherNameInput, fatherNikInput, fatherNationalitySelect].forEach(input => {
                input?.addEventListener('input', () => {
                    if (document.querySelector('input[name="reporter_type"][value="father"]')
                        ?.checked) {
                        updateReporterFields();
                    }
                });
            });

            // Update saat data ibu berubah
            [motherNameInput, motherNikInput, motherNationalitySelect].forEach(input => {
                input?.addEventListener('input', () => {
                    if (document.querySelector('input[name="reporter_type"][value="mother"]')
                        ?.checked) {
                        updateReporterFields();
                    }
                });
            });

            // ============================================
            // FILE UPLOAD HANDLERS (sama)
            // ============================================
            const fileInputs = [{
                    id: 'surat_keterangan_lahir',
                    labelId: 'surat_keterangan_lahir_label',
                    nameId: 'surat_keterangan_lahir_name',
                    errorId: 'surat_keterangan_lahir_error'
                },
                {
                    id: 'ktp_parent',
                    labelId: 'ktp_parent_label',
                    nameId: 'ktp_parent_name',
                    errorId: 'ktp_parent_error'
                },
                {
                    id: 'ktp_witness',
                    labelId: 'ktp_witness_label',
                    nameId: 'ktp_witness_name',
                    errorId: 'ktp_witness_error'
                },
                {
                    id: 'kartu_keluarga',
                    labelId: 'kartu_keluarga_label',
                    nameId: 'kartu_keluarga_name',
                    errorId: 'kartu_keluarga_error'
                },
                {
                    id: 'buku_nikah_1',
                    labelId: 'buku_nikah_1_label',
                    nameId: 'buku_nikah_1_name',
                    errorId: 'buku_nikah_1_error'
                },
                {
                    id: 'buku_nikah_2',
                    labelId: 'buku_nikah_2_label',
                    nameId: 'buku_nikah_2_name',
                    errorId: 'buku_nikah_2_error'
                },
                {
                    id: 'dokumen_lainnya',
                    labelId: 'dokumen_lainnya_label',
                    nameId: 'dokumen_lainnya_name',
                    errorId: 'dokumen_lainnya_error'
                }
            ];

            fileInputs.forEach(input => {
                const fileInput = document.getElementById(input.id);
                if (fileInput) {
                    fileInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        const errorElement = document.getElementById(input.errorId);
                        const nameElement = document.getElementById(input.nameId);
                        const labelElement = document.getElementById(input.labelId);

                        if (errorElement) {
                            errorElement.textContent = '';
                            errorElement.classList.add('hidden');
                        }

                        if (file) {
                            const validExtensions = ['image/jpeg', 'image/jpg'];
                            const maxSize = 5 * 1024 * 1024;

                            if (!validExtensions.includes(file.type)) {
                                if (errorElement) {
                                    errorElement.textContent = 'Format file harus JPEG/JPG';
                                    errorElement.classList.remove('hidden');
                                }
                                fileInput.value = '';
                                return;
                            }

                            if (file.size > maxSize) {
                                if (errorElement) {
                                    errorElement.textContent = 'Ukuran file melebihi 5MB';
                                    errorElement.classList.remove('hidden');
                                }
                                fileInput.value = '';
                                return;
                            }

                            if (nameElement) {
                                nameElement.textContent = file.name;
                                nameElement.classList.remove('hidden');
                            }

                            if (labelElement) {
                                labelElement.textContent = 'Ganti File';
                            }
                        } else {
                            if (nameElement) {
                                nameElement.textContent = '';
                                nameElement.classList.add('hidden');
                            }
                            if (labelElement) {
                                labelElement.textContent = 'Pilih File';
                            }
                        }
                    });
                }
            });

            // ============================================
            // FORM VALIDATION
            // ============================================
            const aktaForm = document.getElementById('aktaForm');
            if (aktaForm) {
                aktaForm.addEventListener('submit', function(e) {
                    let hasError = false;

                    fileInputs.forEach(input => {
                        const fileInput = document.getElementById(input.id);
                        if (fileInput && fileInput.files.length > 0) {
                            const file = fileInput.files[0];
                            const validExtensions = ['image/jpeg', 'image/jpg'];
                            const maxSize = 5 * 1024 * 1024;

                            if (!validExtensions.includes(file.type)) {
                                hasError = true;
                                const errorElement = document.getElementById(input.errorId);
                                if (errorElement) {
                                    errorElement.textContent = 'Format file harus JPEG/JPG';
                                    errorElement.classList.remove('hidden');
                                }
                            } else if (file.size > maxSize) {
                                hasError = true;
                                const errorElement = document.getElementById(input.errorId);
                                if (errorElement) {
                                    errorElement.textContent = 'Ukuran file melebihi 5MB';
                                    errorElement.classList.remove('hidden');
                                }
                            }
                        }
                    });

                    if (hasError) {
                        e.preventDefault();
                        alert('Silakan periksa kembali file yang diunggah.');
                    }
                });
            }

            console.log('NIK Auto-fill System initialized successfully');
        });
        // ============================================
        // OTOMATIS ISI PELAPOR DARI DATA AYAH (CHECKBOX)
        // ============================================

        const autoFillCheckbox = document.getElementById('auto_fill_reporter');
        const reporterFields = {
            name: document.getElementById('reporter_full_name'),
            nik: document.getElementById('reporter_nik'),
            nationality: document.getElementById('reporter_nationality')
        };

        function autoFillFromFather() {
            if (!autoFillCheckbox || !autoFillCheckbox.checked) return;

            // Ambil data dari form ayah
            const fatherName = document.getElementById('father_full_name')?.value;
            const fatherNik = document.getElementById('father_nik')?.value;
            const fatherNationality = document.getElementById('father_nationality')?.value;

            // Isi data ke pelapor
            if (fatherName && reporterFields.name) {
                reporterFields.name.value = fatherName;
                reporterFields.name.classList.add('bg-green-50', 'border-green-500');
            }

            if (fatherNik && reporterFields.nik) {
                reporterFields.nik.value = fatherNik;
                reporterFields.nik.classList.add('bg-green-50', 'border-green-500');
            }

            if (fatherNationality && reporterFields.nationality) {
                reporterFields.nationality.value = fatherNationality;
                reporterFields.nationality.classList.add('bg-green-50', 'border-green-500');
            }

            // Tampilkan pesan sukses
            if (fatherName) {
                showNikMessage(
                    `Data pelapor diisi otomatis dari data ayah: ${fatherName}`,
                    'success',
                    reporterFields.name
                );
            }
        }

        // Event listener untuk checkbox
        if (autoFillCheckbox) {
            autoFillCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    autoFillFromFather();
                } else {
                    // Kosongkan jika checkbox dicentang ulang
                    Object.values(reporterFields).forEach(field => {
                        if (field) {
                            field.value = '';
                            field.classList.remove('bg-green-50', 'border-green-500');
                        }
                    });
                }
            });
        }

        // Juga auto-fill saat data ayah berubah
        ['father_full_name', 'father_nik', 'father_nationality'].forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('input', function() {
                    if (autoFillCheckbox?.checked) {
                        autoFillFromFather();
                    }
                });
            }
        });
        // ============================================
        // FUNGSI MODAL DOKUMEN
        // ============================================

        // Fungsi untuk menampilkan contoh dokumen
        function showDocumentExample(title, imageUrl) {
            const modal = document.getElementById('documentModal');
            const modalTitle = document.getElementById('documentModalTitle');
            const documentContent = document.getElementById('documentContent');
            const downloadBtn = document.getElementById('downloadDocumentBtn');

            // Set judul modal
            modalTitle.textContent = title;

            // Set link download
            downloadBtn.href = imageUrl;
            downloadBtn.download = title.toLowerCase().replace(/ /g, '_') + '.jpg';

            // Tampilkan loading state
            documentContent.innerHTML = `
        <div class="flex flex-col items-center justify-center space-y-4">
            <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
            <p class="text-gray-600">Memuat contoh dokumen...</p>
        </div>
    `;

            // Tampilkan modal
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            // Preload gambar
            const img = new Image();
            img.onload = function() {
                // Tampilkan gambar
                documentContent.innerHTML = `
            <div class="max-w-4xl w-full">
                <div class="bg-white rounded-xl shadow-lg p-4">
                    <img src="${imageUrl}" 
                         alt="${title}" 
                         class="w-full h-auto rounded-lg border border-gray-200 max-h-[70vh] object-contain">
                    <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-700">
                            <strong>Contoh dokumen yang benar:</strong><br>
                            1. Foto jelas dan tidak blur<br>
                            2. Semua informasi terbaca dengan baik<br>
                            3. Tidak ada bagian yang terpotong<br>
                            4. Format JPG/JPEG dengan ukuran maksimal 5MB
                        </p>
                    </div>
                </div>
            </div>
        `;
            };

            img.onerror = function() {
                // Jika gambar tidak ditemukan
                documentContent.innerHTML = `
            <div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Contoh Dokumen Tidak Tersedia</h4>
                <p class="text-gray-600 mb-4">
                    File contoh belum tersedia. Pastikan file gambar ada di folder:
                    <code class="block mt-2 bg-gray-100 p-2 rounded text-sm">public/images/examples/</code>
                </p>
                <p class="text-sm text-gray-500">
                    Anda tetap dapat mengupload dokumen sesuai dengan ketentuan yang diberikan.
                </p>
            </div>
        `;

                // Sembunyikan tombol download jika gambar tidak ada
                downloadBtn.classList.add('hidden');
            };

            img.src = imageUrl;
        }

        // Fungsi untuk menutup modal
        function closeDocumentModal() {
            const modal = document.getElementById('documentModal');
            const downloadBtn = document.getElementById('downloadDocumentBtn');

            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');

            // Reset tombol download
            downloadBtn.classList.remove('hidden');
        }

        // Tambahkan fungsi ke window object agar bisa dipanggil dari onclick
        window.closeDocumentModal = closeDocumentModal;
        window.showDocumentExample = showDocumentExample;

        // Tambahkan event listener untuk tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDocumentModal();
            }
        });

        // Event listener untuk klik di luar modal
        document.getElementById('documentModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeDocumentModal();
            }
        });
    </script>
@endpush
