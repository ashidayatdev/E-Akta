<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Akta Kelahiran</h1>
            <p class="text-gray-600 mt-1">Mengelola semua data pengajuan akta kelahiran dengan mudah.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route( Auth::user()->role === 'admin' ? 'admin.certificates.add' : 'user.certificates.add') }}"
                class="flex items-center space-x-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 font-medium">
                <i class="fas fa-plus text-sm"></i>
                <span>Buat Akta Baru</span>
            </a>
        </div>
    </div>
</div>

<!-- Status Filter Buttons -->
<div class="bg-white rounded-2xl p-6 border border-gray-200 mb-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Filter Berdasarkan Status</h3>
            <p class="text-gray-600 text-sm mt-1">Pilih status untuk melihat data spesifik</p>
        </div>
        <div class="text-sm text-gray-500">
            <i class="fas fa-chart-bar mr-1"></i>
            Total: <span class="font-bold">{{ $statusCounts['ALL'] ?? 0 }}</span> data
        </div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Semua Status (ALL) -->
        <button 
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                {{ ($status ?? 'ALL') === 'ALL' 
                    ? 'bg-blue-50 border border-blue-200' 
                    : 'bg-white border border-gray-200 hover:bg-blue-50/30 hover:border-blue-100' }}"
            onclick="window.location='{{ route( Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates', ['status' => 'ALL']) }}'">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                {{ ($status ?? 'ALL') === 'ALL' 
                    ? 'bg-blue-100 text-blue-600' 
                    : 'bg-blue-50 text-blue-500 group-hover:bg-blue-100 group-hover:text-blue-600' }}">
                <i class="fas fa-layer-group text-lg"></i>
            </div>
            <span class="text-sm font-medium mb-1 
                {{ ($status ?? 'ALL') === 'ALL' 
                    ? 'text-blue-700' 
                    : 'text-gray-700 group-hover:text-blue-600' }}">Semua</span>
            <span class="{{ ($status ?? 'ALL') === 'ALL' 
                    ? 'bg-blue-500 text-white' 
                    : 'bg-blue-100 text-blue-600 group-hover:bg-blue-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $statusCounts['ALL'] ?? 0 }}
            </span>
        </button>

        <!-- PERMOHONAN -->
        <button 
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                {{ $status === 'PERMOHONAN' 
                    ? 'bg-gray-50 border border-gray-300' 
                    : 'bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}"
            onclick="window.location='{{ route(Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates', ['status' => 'PERMOHONAN']) }}'">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                {{ $status === 'PERMOHONAN' 
                    ? 'bg-gray-200 text-gray-700' 
                    : 'bg-gray-50 text-gray-600 group-hover:bg-gray-200 group-hover:text-gray-700' }}">
                <i class="fas fa-file text-lg"></i>
            </div>
            <span class="text-sm font-medium mb-1 
                {{ $status === 'PERMOHONAN' 
                    ? 'text-gray-800' 
                    : 'text-gray-700 group-hover:text-gray-800' }}">Permohonan</span>
            <span class="{{ $status === 'PERMOHONAN' 
                    ? 'bg-gray-600 text-white' 
                    : 'bg-gray-100 text-gray-700 group-hover:bg-gray-600 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $statusCounts['PERMOHONAN'] ?? 0 }}
            </span>
        </button>

        <!-- REVISI -->
        <button 
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                {{ $status === 'REVISI' 
                    ? 'bg-yellow-50 border border-yellow-200' 
                    : 'bg-white border border-gray-200 hover:bg-yellow-50 hover:border-yellow-100' }}"
            onclick="window.location='{{ route(Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates', ['status' => 'REVISI']) }}'">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                {{ $status === 'REVISI' 
                    ? 'bg-yellow-100 text-yellow-600' 
                    : 'bg-yellow-50 text-yellow-500 group-hover:bg-yellow-100 group-hover:text-yellow-600' }}">
                <i class="fas fa-pen-to-square text-lg"></i>
            </div>
            <span class="text-sm font-medium mb-1 
                {{ $status === 'REVISI' 
                    ? 'text-yellow-700' 
                    : 'text-gray-700 group-hover:text-yellow-600' }}">Revisi</span>
            <span class="{{ $status === 'REVISI' 
                    ? 'bg-yellow-500 text-white' 
                    : 'bg-yellow-100 text-yellow-600 group-hover:bg-yellow-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $statusCounts['REVISI'] ?? 0 }}
            </span>
        </button>

        <!-- DISETUJUI -->
        <button 
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                {{ $status === 'DISETUJUI' 
                    ? 'bg-green-50 border border-green-200' 
                    : 'bg-white border border-gray-200 hover:bg-green-50 hover:border-green-100' }}"
            onclick="window.location='{{ route(Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates', ['status' => 'DISETUJUI']) }}'">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                {{ $status === 'DISETUJUI' 
                    ? 'bg-green-100 text-green-600' 
                    : 'bg-green-50 text-green-500 group-hover:bg-green-100 group-hover:text-green-600' }}">
                <i class="fas fa-check-double text-lg"></i>
            </div>
            <span class="text-sm font-medium mb-1 
                {{ $status === 'DISETUJUI' 
                    ? 'text-green-700' 
                    : 'text-gray-700 group-hover:text-green-600' }}">Disetujui</span>
            <span class="{{ $status === 'DISETUJUI' 
                    ? 'bg-green-500 text-white' 
                    : 'bg-green-100 text-green-600 group-hover:bg-green-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $statusCounts['DISETUJUI'] ?? 0 }}
            </span>
        </button>

        <!-- DITOLAK -->
        <button 
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                {{ $status === 'DITOLAK' 
                    ? 'bg-red-50 border border-red-200' 
                    : 'bg-white border border-gray-200 hover:bg-red-50 hover:border-red-100' }}"
            onclick="window.location='{{ route(Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates', ['status' => 'DITOLAK']) }}'">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                {{ $status === 'DITOLAK' 
                    ? 'bg-red-100 text-red-600' 
                    : 'bg-red-50 text-red-500 group-hover:bg-red-100 group-hover:text-red-600' }}">
                <i class="fas fa-ban text-lg"></i>
            </div>
            <span class="text-sm font-medium mb-1 
                {{ $status === 'DITOLAK' 
                    ? 'text-red-700' 
                    : 'text-gray-700 group-hover:text-red-600' }}">Ditolak</span>
            <span class="{{ $status === 'DITOLAK' 
                    ? 'bg-red-500 text-white' 
                    : 'bg-red-100 text-red-600 group-hover:bg-red-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $statusCounts['DITOLAK'] ?? 0 }}
            </span>
        </button>

        <!-- SELESAI -->
        <button 
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                {{ $status === 'SELESAI' 
                    ? 'bg-teal-50 border border-teal-200' 
                    : 'bg-white border border-gray-200 hover:bg-teal-50 hover:border-teal-100' }}"
            onclick="window.location='{{ route(Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates', ['status' => 'SELESAI']) }}'">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                {{ $status === 'SELESAI' 
                    ? 'bg-teal-100 text-teal-600' 
                    : 'bg-teal-50 text-teal-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                <i class="fas fa-flag-checkered text-lg"></i>
            </div>
            <span class="text-sm font-medium mb-1 
                {{ $status === 'SELESAI' 
                    ? 'text-teal-700' 
                    : 'text-gray-700 group-hover:text-teal-600' }}">Selesai</span>
            <span class="{{ $status === 'SELESAI' 
                    ? 'bg-teal-500 text-white' 
                    : 'bg-teal-100 text-teal-600 group-hover:bg-teal-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $statusCounts['SELESAI'] ?? 0 }}
            </span>
        </button>
    </div>
</div>

<!-- Pending Approvals -->
<div class="bg-white rounded-2xl p-6 border border-gray-200">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">
                @if($status === 'PERMOHONAN')
                    Data Permohonan
                @elseif($status === 'REVISI')
                    Data Revisi
                @elseif($status === 'DISETUJUI')
                    Data Disetujui
                @elseif($status === 'DITOLAK')
                    Data Ditolak
                @elseif($status === 'SELESAI')
                    Data Selesai
                @else
                    Pengajuan Menunggu
                @endif
            </h3>
            <p class="text-gray-600 text-sm mt-1">
                @if($status === 'PERMOHONAN')
                    {{ $count }} permohonan ditemukan
                @elseif($status === 'REVISI')
                    {{ $count }} data revisi ditemukan
                @elseif($status === 'DISETUJUI')
                    {{ $count }} akta disetujui ditemukan
                @elseif($status === 'DITOLAK')
                    {{ $count }} akta ditolak ditemukan
                @elseif($status === 'SELESAI')
                    {{ $count }} akta selesai ditemukan
                @else
                    {{ $count }} akta kelahiran perlu verifikasi
                @endif
            </p>
        </div>
        <!-- Search -->
        <form method="GET" action="{{ route(Auth::user()->role === 'admin' ? 'admin.certificates' : 'user.certificates') }}" class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-sliders-h text-gray-400"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}"
                class="pl-10 pr-4 py-2.5 w-64 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                placeholder="Cari data...">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <button type="submit"
                class="absolute right-0 w-10 top-1/2 transform -translate-y-1/2 p-2 text-gray-500 hover:text-white border border-transparent hover:border-blue-500 hover:bg-gradient-to-r hover:from-blue-500 hover:to-blue-600 rounded-lg transition-all duration-200">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap w-20">
                            No
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Bayi
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Orang Tua
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Saksi
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Pelapor
                        </th>
                        <th class="text-center py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Status
                        </th>
                        @if($status === 'DITOLAK')
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                                Alasan Penolakan
                            </th>
                        @endif
                        <th class="flex text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap justify-center">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @if($babyDatas->count() > 0)
                        @foreach ($babyDatas as $data)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="py-4 px-6">
                                    {{ ($babyDatas->currentPage() - 1) * $babyDatas->perPage() + $loop->iteration }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-gray-900">{{ $data->baby->first_name }} {{ $data->baby->last_name }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="font-medium text-gray-900 mb-1 text-sm">
                                        Ayah • {{ $data->father->first_name }} {{ $data->father->last_name }}
                                    </p>
                                    <p class="font-medium text-gray-900 text-sm">
                                        Ibu • {{ $data->mother->first_name }} {{ $data->mother->last_name }}
                                    </p>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="font-medium text-gray-900 mb-1 text-sm">
                                        Saksi-1 • {{ $data->witness1->first_name }} {{ $data->witness1->last_name }}
                                    </p>
                                    <p class="font-medium text-gray-900 text-sm">
                                        Saksi-2 • {{ $data->witness2->first_name }} {{ $data->witness2->last_name }}
                                    </p>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-sm text-gray-900">{{ $data->reporter->first_name }}
                                        {{ $data->reporter->last_name }}</div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if ($data->status === 'PERMOHONAN')
                                        <span class="px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-xs font-bold">
                                            PERMOHONAN
                                        </span>
                                    @elseif ($data->status === 'REVISI')
                                        <span class="px-3 py-1 bg-yellow-500 text-white rounded-full text-xs font-bold">
                                            REVISI
                                        </span>
                                    @elseif ($data->status === 'DISETUJUI')
                                        <span class="px-3 py-1 bg-blue-500 text-white rounded-full text-xs font-bold">
                                            DISETUJUI
                                        </span>
                                    @elseif ($data->status === 'DITOLAK')
                                        <span class="px-3 py-1 bg-red-500 text-white rounded-full text-xs font-bold">
                                            DITOLAK
                                        </span>
                                    @elseif ($data->status === 'SELESAI')
                                        <span class="px-3 py-1 bg-green-500 text-white rounded-full text-xs font-bold">
                                            SELESAI
                                        </span>
                                    @endif
                                </td>
                                @if($status === 'DITOLAK')
                                <td class="py-4 px-6">
                                    <div class="text-sm text-gray-900">{{ $data->rejection_reason }}</div>
                                </td>  
                                @endif
                                <td class="w-auto pr-4">
                                    <div class="flex items-center space-x-2 justify-end mr-12">
                                        @if ($data->status === 'SELESAI')
                                            <form action="{{ route(Auth::user()->role === 'admin' ? 'admin.certificates.archive' : 'user.certificates.archive', $data->id) }}" method="GET">
                                                <button type="submit"
                                                    class="cursor-pointer w-8 h-8 flex items-center justify-center
                                                        bg-purple-400 text-white rounded-lg
                                                        hover:bg-purple-700 transition-colors"
                                                    title="Download Arsip">
                                                    <i class="fas fa-download text-sm"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.certificates.edit' : 'user.certificates.edit', $data->id) }}"
                                            class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center text-green-600 hover:bg-green-200 transition-colors duration-200"
                                            title="Edit">
                                            <i class="fas fa-edit text-sm"></i>
                                        </a>
                                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.certificates.detail' : 'user.certificates.detail', $data->id) }}"
                                            class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 hover:bg-blue-200 transition-colors">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>
                                        <button
                                            onclick="openDeleteModal({{ $data->id }}, '{{ $data->certificate_number }}', this)"
                                            class="cursor-pointer w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center text-red-600 hover:bg-red-200 transition-colors duration-200"
                                            title="Hapus">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="py-16 text-center">
                                <div class="text-gray-500">
                                    <i class="fas fa-folder-open text-4xl mb-3 text-gray-300"></i>
                                    <p class="font-medium text-lg">Tidak ada data akta</p>
                                    <p class="text-sm mt-2">
                                        @if($status === 'PERMOHONAN')
                                            Tidak ditemukan data permohonan
                                        @elseif($status === 'REVISI')
                                            Tidak ditemukan data revisi
                                        @elseif($status === 'DISETUJUI')
                                            Tidak ditemukan akta yang disetujui
                                        @elseif($status === 'DITOLAK')
                                            Tidak ditemukan akta yang ditolak
                                        @elseif($status === 'SELESAI')
                                            Tidak ditemukan akta yang selesai
                                        @elseif(request('search'))
                                            Tidak ditemukan data dengan pencarian "{{ request('search') }}"
                                        @else
                                            Belum ada data akta kelahiran
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <!-- Modal Delete dengan Icon -->
        <div id="deleteModal"
            class="hidden fixed inset-0 bg-white-100 bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="bg-white/90 backdrop-blur-md p-6 rounded-2xl w-120 shadow-lg space-y-8">
                <!-- Icon & Header -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">Hapus Akta Kelahiran?</h2>
                    <p class="text-sm text-gray-600">Nomor Akta: <span id="deleteCertificateNumber"
                            class="font-semibold"></span></p>
                    <p class="text-sm text-red-600 mt-3"><i class="fas fa-info-circle mr-1"></i>Semua data terkait akan
                        dihapus permanen</p>
                </div>

                <!-- Buttons -->
                <div class="flex justify-center space-x-3">
                    <button type="button" onclick="closeDeleteModal()"
                        class="cursor-pointer px-6 py-2.5 bg-gray-400 hover:bg-gray-600 text-white rounded-lg font-semibold transition-colors duration-200">
                        Batal
                    </button>

                    <button id="confirmDeleteBtn"
                        class="cursor-pointer px-6 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors duration-200">
                        <i class="fas fa-trash mr-2"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
        
        @if($babyDatas->count() > 0)
        <div class="px-6 py-4">
            {{ $babyDatas->links('pagination::tailwind') }}
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Base URL langsung dari role Laravel
    const baseUrl = "{{ auth()->user()->role === 'admin' ? route('admin.certificates') : route('user.certificates') }}";

    const csrfToken = "{{ csrf_token() }}";

    window.deleteBirthCertificate = function () {
        if (!window.currentCertificateId) return;

        const confirmBtn = document.getElementById("confirmDeleteBtn");
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin mr-2"></i>Menghapus...';
        confirmBtn.disabled = true;

        if (window.currentDeleteButton) {
            window.currentDeleteButton.innerHTML =
                '<i class="fas fa-spinner fa-spin text-sm"></i>';
            window.currentDeleteButton.disabled = true;
        }

        fetch(`${baseUrl}/delete/${window.currentCertificateId}`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Content-Type": "application/json",
                Accept: "application/json",
            },
            body: JSON.stringify({
                _method: "DELETE",
            }),
        })
        .then((response) => {
            if (!response.ok) {
                return response.json().then((errorData) => {
                    throw new Error(
                        errorData.message || `HTTP error! status: ${response.status}`
                    );
                });
            }
            return response.json();
        })
        .then((data) => {
            if (data.success) {
                window.closeDeleteModal();
                window.showNotification("success", data.message);
                setTimeout(() => {
                    // Redirect ke daftar akta sesuai role
                    window.location.href = baseUrl;
                }, 1500);
            } else {
                throw new Error(data.message || "Terjadi kesalahan tidak diketahui");
            }
        })
        .catch((error) => {
            console.error("Delete Error:", error);
            confirmBtn.innerHTML = originalText;
            confirmBtn.disabled = false;
            if (window.currentDeleteButton) {
                window.currentDeleteButton.innerHTML =
                    '<i class="fas fa-trash text-sm"></i>';
                window.currentDeleteButton.disabled = false;
            }
            window.showNotification("error", "Gagal menghapus akta: " + error.message);
        });
    };
</script>
@endpush
