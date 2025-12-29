<!-- Breadcrumb -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Pengajuan</h1>
            <p class="text-gray-600 mt-1">{{ $birthCertificate->certificate_number }} -
                {{ $birthCertificate->baby->first_name }}
                {{ $birthCertificate->baby->last_name }}</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="flex items-center space-x-3">
                <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates') }}"
                    class="cursor-pointer flex items-center space-x-2 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <span>Kembali</span>
                </a>
                @if ($birthCertificate->status === 'SELESAI')
                    <form action="{{ route(Auth::user()->role === 'admin' ? 'admin.certificates.archive' : 'user.certificates.archive', $birthCertificate->id) }}" method="GET">
                        <button type="submit"
                            class="cursor-pointer w-full flex items-center justify-center space-x-2 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-file-image"></i>
                            <span>Download Arsip (JPG)</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Information -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Data Bayi -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Bayi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <p class="text-gray-900">{{ $birthCertificate->baby->first_name }}
                        {{ $birthCertificate->baby->last_name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <p class="text-gray-900">
                        {{ $birthCertificate->baby->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK Bayi</label>
                    <p class="text-gray-900">{{ $birthCertificate->baby->nik ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <p class="text-gray-900">
                        {{ \Carbon\Carbon::parse($birthCertificate->birth_date)->translatedFormat('j F Y') ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Lahir</label>
                    <p class="text-gray-900">
                        {{ \Carbon\Carbon::parse($birthCertificate->birth_time)->format('H:i') ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Anak Ke-</label>
                    <p class="text-gray-900">{{ $birthCertificate->birth_order }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Berat Badan</label>
                    <p class="text-gray-900">{{ $birthCertificate->baby_weight }} Kg</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Badan</label>
                    <p class="text-gray-900">{{ $birthCertificate->baby_length }} cm</p>
                </div>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Orang Tua</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Ayah -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Ayah</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <p class="text-gray-900">{{ $birthCertificate->father->first_name }}
                                {{ $birthCertificate->father->last_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                            <p class="text-gray-900">{{ $birthCertificate->father->nik }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kewarganegaraan</label>
                            <p class="text-gray-900">{{ $birthCertificate->father->nationality }}</p>
                        </div>
                    </div>
                </div>
                <!-- Ibu -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Ibu</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <p class="text-gray-900">{{ $birthCertificate->mother->first_name }}
                                {{ $birthCertificate->mother->last_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                            <p class="text-gray-900">{{ $birthCertificate->mother->nik }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kewarganegaraan</label>
                            <p class="text-gray-900">{{ $birthCertificate->mother->nationality }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kontak Orang Tua -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <h4 class="font-semibold text-gray-900 mb-3">Kontak Orang Tua</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="text-gray-900">{{ $birthCertificate->email_parent }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                        <p class="text-gray-900">{{ $birthCertificate->phone_parent }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Pelapor -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Pelapor</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <p class="text-gray-900">{{ $birthCertificate->reporter->first_name }}
                        {{ $birthCertificate->reporter->last_name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                    <p class="text-gray-900">{{ $birthCertificate->reporter->nik }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kewarganegaraan</label>
                    <p class="text-gray-900">{{ $birthCertificate->reporter->nationality }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hubungan dengan Bayi</label>
                    <p class="text-gray-900">
                        @if ($birthCertificate->reporter_id == $birthCertificate->father_id)
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Ayah</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Lainnya</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Data Saksi -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Saksi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Saksi 1 -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Saksi 1</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <p class="text-gray-900">{{ $birthCertificate->witness1->first_name }}
                                {{ $birthCertificate->witness1->last_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                            <p class="text-gray-900">{{ $birthCertificate->witness1->nik }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kewarganegaraan</label>
                            <p class="text-gray-900">{{ $birthCertificate->witness1->nationality }}</p>
                        </div>
                    </div>
                </div>
                <!-- Saksi 2 -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Saksi 2</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <p class="text-gray-900">{{ $birthCertificate->witness2->first_name }}
                                {{ $birthCertificate->witness2->last_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                            <p class="text-gray-900">{{ $birthCertificate->witness2->nik }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kewarganegaraan</label>
                            <p class="text-gray-900">{{ $birthCertificate->witness2->nationality }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Kelahiran -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Kelahiran</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                    <p class="text-gray-900">{{ $birthCertificate->birth_location_name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Lokasi</label>
                    <p class="text-gray-900">{{ $birthCertificate->birth_location_type }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelahiran</label>
                    <p class="text-gray-900">{{ $birthCertificate->birth_type }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penolong Kelahiran</label>
                    <p class="text-gray-900">{{ $birthCertificate->birth_assistant }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                    <p class="text-gray-900">{{ $birthCertificate->birth_address }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Status & Aksi -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Pengajuan</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Status</span>
                    @if ($birthCertificate->status === 'PERMOHONAN')
                        <span class="px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-xs font-bold">
                            PERMOHONAN
                        </span>
                    @elseif ($birthCertificate->status === 'REVISI')
                        <span class="px-3 py-1 bg-yellow-500 text-white rounded-full text-xs font-bold">
                            REVISI
                        </span>
                    @elseif ($birthCertificate->status === 'DISETUJUI')
                        <span class="px-3 py-1 bg-blue-500 text-white rounded-full text-xs font-bold">
                            DISETUJUI
                        </span>
                    @elseif ($birthCertificate->status === 'DITOLAK')
                        <span class="px-3 py-1 bg-red-500 text-white rounded-full text-xs font-bold">
                            DITOLAK
                        </span>
                    @elseif ($birthCertificate->status === 'SELESAI')
                        <span class="px-3 py-1 bg-green-500 text-white rounded-full text-xs font-bold">
                            SELESAI
                        </span>
                    @endif
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Nomor Akta</span>
                    <span class="text-sm text-gray-900 font-medium">{{ $birthCertificate->certificate_number }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Tanggal Pengajuan</span>
                    <span
                        class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($birthCertificate->created_at)->translatedFormat('j F Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Diajukan Oleh</span>
                    <span
                        class="text-sm text-gray-900">{{ $birthCertificate->submittedBy->person->first_name ?? 'Admin' }}
                        {{ $birthCertificate->submittedBy->person->last_name ?? '' }}</span>
                </div>
                @if ($birthCertificate->processed_at)
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Diproses Pada</span>
                        <span
                            class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($birthCertificate->processed_at)->translatedFormat('j F Y') }}</span>
                    </div>
                @endif
                @if ($birthCertificate->rejection_reason && $birthCertificate->status === 'REJECTED')
                    <div class="pt-3 border-t border-gray-200">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan</label>
                        <p class="text-sm text-gray-900 bg-red-50 p-3 rounded-lg">
                            {{ $birthCertificate->rejection_reason }}</p>
                    </div>
                @endif
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-6 space-y-3">
                @if ($birthCertificate->status === 'DISETUJUI' && Auth::user()->role === 'admin')
                    <button onclick="openCompleteModal({{ $birthCertificate->id }})"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-green-500 text-white rounded-xl hover:bg-green-600 transition-colors font-medium">
                        <i class="fas fa-check mr-2"></i>
                        <span>Selesai</span>
                    </button>
                    <a href="{{ route('admin.certificates.edit', $birthCertificate->id) }}"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition-colors font-medium">
                        <i class="fas fa-edit mr-2"></i>
                        <span>Edit Data</span>
                    </a>
                @elseif ($birthCertificate->status === 'SELESAI' && Auth::user()->role === 'admin')
                    <a href="{{ route('admin.certificates.edit', $birthCertificate->id) }}"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition-colors font-medium">
                        <i class="fas fa-edit mr-2"></i>
                        <span>Edit Data</span>
                    </a>
                @elseif ($birthCertificate->status === 'DITOLAK' && Auth::user()->role === 'admin')
                    <button onclick="openApprovedModal({{ $birthCertificate->id }})"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition-colors font-medium">
                        <i class="fas fa-check mr-2"></i>
                        <span>Setujui</span>
                    </button>
                    <a href="{{ route('admin.certificates.edit', $birthCertificate->id) }}"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition-colors font-medium">
                        <i class="fas fa-edit mr-2"></i>
                        <span>Edit Data</span>
                    </a>
                @elseif(Auth::user()->role === 'admin')
                    <button onclick="openApprovedModal({{ $birthCertificate->id }})"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition-colors font-medium">
                        <i class="fas fa-check mr-2"></i>
                        <span>Setujui</span>
                    </button>
                    <button onclick="openRejectModal({{ $birthCertificate->id }})"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors font-medium">
                        <i class="fas fa-times mr-2"></i>
                        <span>Tolak</span>
                    </button>
                    <a href="{{ route('admin.certificates.edit', $birthCertificate->id) }}"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition-colors font-medium">
                        <i class="fas fa-edit mr-2"></i>
                        <span>Edit Data</span>
                    </a>
                @elseif(Auth::user()->role === 'user')
                    <a href="{{ route('user.certificates.edit', $birthCertificate->id) }}"
                        class="cursor-pointer w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition-colors font-medium">
                        <i class="fas fa-edit mr-2"></i>
                        <span>Edit Data</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Dokumen -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Dokumen</h3>
            <div class="space-y-3">
                @php
                    $fileRecord = $birthCertificate->files->first();
                @endphp

                <!-- Surat Keterangan Lahir -->
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-xl">
                    <div class="flex items-center space-x-3">
                        @if ($fileRecord && $fileRecord->birth_certificate_path)
                            <i class="fas fa-file-medical text-blue-500"></i>
                        @else
                            <i class="fas fa-file text-gray-400"></i>
                        @endif
                        <span class="text-sm font-medium">Surat Keterangan Lahir</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if ($fileRecord && $fileRecord->birth_certificate_path)
                            <button
                                onclick="openDocumentModal('{{ Storage::url($fileRecord->birth_certificate_path) }}', 'Surat Keterangan Lahir')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700" title="Lihat Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ Storage::url($fileRecord->birth_certificate_path) }}" download
                                class="text-green-600 hover:text-green-700" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                        @else
                            <span class="text-xs text-gray-500">Belum diupload</span>
                        @endif
                    </div>
                </div>

                <!-- KTP Orang Tua -->
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-xl">
                    <div class="flex items-center space-x-3">
                        @if ($fileRecord && $fileRecord->ktp_parent_path)
                            <i class="fas fa-id-card text-blue-500"></i>
                        @else
                            <i class="fas fa-file text-gray-400"></i>
                        @endif
                        <span class="text-sm font-medium">KTP Orang Tua</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if ($fileRecord && $fileRecord->ktp_parent_path)
                            <button
                                onclick="openDocumentModal('{{ Storage::url($fileRecord->ktp_parent_path) }}', 'KTP Orang Tua')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700" title="Lihat Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ Storage::url($fileRecord->ktp_parent_path) }}" download
                                class="text-green-600 hover:text-green-700" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                        @else
                            <span class="text-xs text-gray-500">Belum diupload</span>
                        @endif
                    </div>
                </div>

                <!-- KTP Saksi -->
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-xl">
                    <div class="flex items-center space-x-3">
                        @if ($fileRecord && $fileRecord->ktp_witness_path)
                            <i class="fas fa-id-card text-blue-500"></i>
                        @else
                            <i class="fas fa-file text-gray-400"></i>
                        @endif
                        <span class="text-sm font-medium">KTP Saksi</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if ($fileRecord && $fileRecord->ktp_witness_path)
                            <button
                                onclick="openDocumentModal('{{ Storage::url($fileRecord->ktp_witness_path) }}', 'KTP Saksi')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700" title="Lihat Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ Storage::url($fileRecord->ktp_witness_path) }}" download
                                class="text-green-600 hover:text-green-700" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                        @else
                            <span class="text-xs text-gray-500">Belum diupload</span>
                        @endif
                    </div>
                </div>

                <!-- Kartu Keluarga -->
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-xl">
                    <div class="flex items-center space-x-3">
                        @if ($fileRecord && $fileRecord->kartu_keluarga_path)
                            <i class="fas fa-home text-blue-500"></i>
                        @else
                            <i class="fas fa-file text-gray-400"></i>
                        @endif
                        <span class="text-sm font-medium">Kartu Keluarga</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if ($fileRecord && $fileRecord->kartu_keluarga_path)
                            <button
                                onclick="openDocumentModal('{{ Storage::url($fileRecord->kartu_keluarga_path) }}', 'Kartu Keluarga')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700" title="Lihat Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ Storage::url($fileRecord->kartu_keluarga_path) }}" download
                                class="text-green-600 hover:text-green-700" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                        @else
                            <span class="text-xs text-gray-500">Belum diupload</span>
                        @endif
                    </div>
                </div>

                <!-- Buku Nikah Halaman 1 -->
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-xl">
                    <div class="flex items-center space-x-3">
                        @if ($fileRecord && $fileRecord->buku_nikah_1_path)
                            <i class="fas fa-heart text-blue-500"></i>
                        @else
                            <i class="fas fa-file text-gray-400"></i>
                        @endif
                        <span class="text-sm font-medium">Buku Nikah (Halaman 1)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if ($fileRecord && $fileRecord->buku_nikah_1_path)
                            <button
                                onclick="openDocumentModal('{{ Storage::url($fileRecord->buku_nikah_1_path) }}', 'Buku Nikah Halaman 1')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700" title="Lihat Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ Storage::url($fileRecord->buku_nikah_1_path) }}" download
                                class="text-green-600 hover:text-green-700" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                        @else
                            <span class="text-xs text-gray-500">Belum diupload</span>
                        @endif
                    </div>
                </div>

                <!-- Buku Nikah Halaman 2 -->
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-xl">
                    <div class="flex items-center space-x-3">
                        @if ($fileRecord && $fileRecord->buku_nikah_2_path)
                            <i class="fas fa-heart text-blue-500"></i>
                        @else
                            <i class="fas fa-file text-gray-400"></i>
                        @endif
                        <span class="text-sm font-medium">Buku Nikah (Halaman 2)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if ($fileRecord && $fileRecord->buku_nikah_2_path)
                            <button
                                onclick="openDocumentModal('{{ Storage::url($fileRecord->buku_nikah_2_path) }}', 'Buku Nikah Halaman 2')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700" title="Lihat Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ Storage::url($fileRecord->buku_nikah_2_path) }}" download
                                class="text-green-600 hover:text-green-700" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                        @else
                            <span class="text-xs text-gray-500">Belum diupload</span>
                        @endif
                    </div>
                </div>

                <!-- Dokumen Lainnya -->
                @if ($fileRecord && $fileRecord->other_document_path)
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-file-alt text-blue-500"></i>
                            <span class="text-sm font-medium">Dokumen Lainnya</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button
                                onclick="openDocumentModal('{{ Storage::url($fileRecord->other_document_path) }}', 'Dokumen Lainnya')"
                                class="cursor-pointer text-blue-600 hover:text-blue-700" title="Lihat Dokumen">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ Storage::url($fileRecord->other_document_path) }}" download
                                class="text-green-600 hover:text-green-700" title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Aktivitas Terkini -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Aktivitas</h3>
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-plus text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Pengajuan dibuat</p>
                        <p class="text-xs text-gray-500 mt-1">
                            Oleh: {{ $birthCertificate->submittedBy->person->first_name ?? 'Admin' }}
                            {{ $birthCertificate->submittedBy->person->last_name ?? '' }} •
                            {{ \Carbon\Carbon::parse($birthCertificate->created_at)->translatedFormat('j F Y H:i') }}
                        </p>
                    </div>
                </div>

                @if ($birthCertificate->status === 'DISETUJUI' || $birthCertificate->status === 'SELESAI')
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">
                                {{ $birthCertificate->status === 'SELESAI' ? 'Pengajuan selesai' : 'Pengajuan disetujui' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                @if ($birthCertificate->processedBy)
                                    Oleh: {{ $birthCertificate->processedBy->person->first_name ?? '' }}
                                    {{ $birthCertificate->processedBy->person->last_name ?? '' }} •
                                @endif
                                {{ \Carbon\Carbon::parse($birthCertificate->processed_at ?? $birthCertificate->updated_at)->translatedFormat('j F Y H:i') }}
                            </p>
                        </div>
                    </div>
                @elseif ($birthCertificate->status === 'DITOLAK')
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-times text-red-600 text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">Pengajuan ditolak</p>
                            <p class="text-xs text-gray-500 mt-1">
                                @if ($birthCertificate->processedBy)
                                    Oleh: {{ $birthCertificate->processedBy->person->first_name ?? '' }}
                                    {{ $birthCertificate->processedBy->person->last_name ?? '' }} •
                                @endif
                                {{ \Carbon\Carbon::parse($birthCertificate->processed_at ?? $birthCertificate->updated_at)->translatedFormat('j F Y H:i') }}
                            </p>
                        </div>
                    </div>
                @endif

                @if ($birthCertificate->status === 'REVISI')
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-edit text-yellow-600 text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">Memerlukan revisi</p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($birthCertificate->updated_at)->translatedFormat('j F Y H:i') }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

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
<!-- Modal Reject -->
<div id="completeModal"
    class="hidden fixed inset-0 bg-white-100 bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white/90 backdrop-blur-md p-6 rounded-2xl w-120 shadow-lg space-y-6">
        <!-- Header -->
        <div>
            <h2 class="text-xl font-bold text-gray-900">Apakah anda yakin berkas sudah selesai?</h2>
            <p class="text-sm text-gray-600">Nomor Akta: <span id="rejectCertificateNumber"
                    class="font-semibold">{{ $birthCertificate->certificate_number }}</span></p>
        </div>

        <!-- Form -->
        <form id="completeForm" action="{{ route('admin.certificates.update.status', $birthCertificate->id) }}" method="POST"
            class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="SELESAI">

            <input name="registration_number" required
                class="w-full border border-gray-300 p-3 rounded-xl resize-none focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent"
                placeholder="Masukkan nomor registrasi" />

            <!-- Buttons -->
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeCompleteModal()"
                    class="cursor-pointer px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200">
                    Batal
                </button>

                <button type="submit"
                    class="cursor-pointer px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition-colors duration-200">
                    Selesai
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Approved -->
<div id="approvedModal"
    class="hidden fixed inset-0 bg-white-100 bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white/90 backdrop-blur-md p-6 rounded-2xl w-120 shadow-lg space-y-10">
        <!-- Header -->
        <div>
            <h2 class="text-xl font-bold text-gray-900">Apakah anda yakin ingin menyetujui pengajuan akta ini?</h2>
            <p class="text-sm text-gray-600">Nomor Akta: {{ $birthCertificate->certificate_number }}</p>
        </div>

        <!-- Form -->
        <form id="approvedForm" action="{{ route('admin.certificates.update.status', $birthCertificate->id) }}" method="POST"
            class="space-y-4 text-center">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="DISETUJUI">

            <!-- Buttons -->
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeApprovedModal()"
                    class="cursor-pointer px-4 py-2 bg-red-400 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors duration-200">
                    Batal
                </button>

                <button type="submit"
                    class="cursor-pointer px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition-colors duration-200">
                    Setujui
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reject -->
<div id="rejectModal"
    class="hidden fixed inset-0 bg-white-100 bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white/90 backdrop-blur-md p-6 rounded-2xl w-180 shadow-lg space-y-6">
        <!-- Header -->
        <div>
            <h2 class="text-xl font-bold text-gray-900">Alasan Penolakan</h2>
            <p class="text-sm text-gray-600">Nomor Akta: <span id="rejectCertificateNumber"
                    class="font-semibold">{{ $birthCertificate->certificate_number }}</span></p>
        </div>

        <!-- Form -->
        <form id="rejectForm" action="{{ route('admin.certificates.update.status', $birthCertificate->id) }}" method="POST"
            class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="DITOLAK">

            <textarea name="rejection_reason" required
                class="w-full border border-gray-300 p-3 rounded-xl resize-none focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent h-80"
                placeholder="Tuliskan alasan kenapa akta ditolak..."></textarea>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeRejectModal()"
                    class="cursor-pointer px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200">
                    Batal
                </button>

                <button type="submit"
                    class="cursor-pointer px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors duration-200">
                    Kirim
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        // Fungsi untuk modal dokumen
        function openDocumentModal(url, title) {
            document.getElementById('documentModal').classList.remove('hidden');
            document.getElementById('documentModalTitle').textContent = title;
            document.getElementById('downloadDocumentBtn').href = url;

            const contentDiv = document.getElementById('documentContent');
            contentDiv.innerHTML = '';

            const extension = url.split('.').pop().toLowerCase();

            if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
                const img = document.createElement('img');
                img.src = url;
                img.className = 'max-w-full max-h-full object-contain';
                img.onload = function() {
                    contentDiv.appendChild(img);
                };
                img.onerror = function() {
                    contentDiv.innerHTML = '<p class="text-red-500">Gagal memuat gambar</p>';
                };
            } else {
                contentDiv.innerHTML =
                    '<p class="text-gray-500">Format file tidak dapat ditampilkan preview. Silakan download untuk melihat.</p>';
            }
        }

        function closeDocumentModal() {
            document.getElementById('documentModal').classList.add('hidden');
            document.getElementById('documentContent').innerHTML = '';
        }

        // Modal functions
        function openCompleteModal(id) {
            document.getElementById('completeModal').classList.remove('hidden');
        }

        function closeCompleteModal() {
            document.getElementById('completeModal').classList.add('hidden');
        }

        function openApprovedModal(id) {
            document.getElementById('approvedModal').classList.remove('hidden');
        }

        function closeApprovedModal() {
            document.getElementById('approvedModal').classList.add('hidden');
        }

        function openRejectModal(id) {
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }

        // Tambahkan fungsi ke window object
        window.openDocumentModal = openDocumentModal;
        window.closeDocumentModal = closeDocumentModal;
    </script>
@endpush
