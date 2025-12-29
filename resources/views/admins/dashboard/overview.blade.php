<!-- Breadcrumb -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600 mt-1">Overview sistem akta kelahiran digital</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <!-- Total Certificates -->
    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Akta</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $aktaCountOfThisMonth }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-green-600 text-sm font-medium">{{ $percentage }}%</span>
                    <span class="text-gray-500 text-sm ml-2">dari bulan lalu</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-folder text-blue-600 text-lg"></i>
            </div>
        </div>
    </div>

    <!-- Pending -->
    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Menunggu Verifikasi</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $aktaDraft }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-orange-600 text-sm font-medium">Perlu Tindakan</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-clock text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Approved -->
    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Disetujui</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $aktaApproved }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-gray-500 text-sm">Berkas yang telah disetujui</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Users -->
    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Pengguna Aktif</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $userActive }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-blue-600 text-sm font-medium">Pengguna yang sudah diaktivasi</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-8">
    <!-- Activity Chart -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Trend Pengajuan</h3>
            <div class="relative inline-block text-left">
                <details class="group">
                    <summary
                        class="flex items-center justify-between w-48 cursor-pointer select-none rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-200 list-none">
                        <span id="rangeLabel">7 Hari Terakhir</span>
                        <svg class="h-4 w-4 text-gray-400 transition-transform duration-200 group-open:rotate-180"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8l4 4 4-4" />
                        </svg>
                    </summary>

                    <div
                        class="absolute right-0 mt-2 w-48 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 group-open:animate-fadeIn z-10">
                        <ul class="py-1 text-sm text-gray-700">
                            <li>
                                <a href="#" onclick="updateChart(7)"
                                    class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-150">7
                                    Hari Terakhir</a>
                            </li>
                            <li>
                                <a href="#" onclick="updateChart(30)"
                                    class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-150">30
                                    Hari Terakhir</a>
                            </li>
                        </ul>
                    </div>
                </details>
            </div>

        </div>
        @if ($countChart > 0)
            <canvas id="chart" data-labels7='@json($labels7)' data-data7='@json($data7)'
                data-labels30='@json($labels30)' data-data30='@json($data30)' class="h-64">
            </canvas>

            {{-- {{ $countChart }} --}}
        @else
            <div class="h-64 flex items-center justify-center bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl">
                <div class="text-center text-gray-500">
                    <i class="fas fa-chart-line text-4xl mb-3 text-blue-400"></i>
                    <p class="font-medium">Visualisasi Data Trend</p>
                    <p class="text-sm mt-1">Chart akan ditampilkan di sini</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Aktivitas Terkini</h3>
        <div class="space-y-4">
            <!-- Activity Item -->
            <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-green-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900">Akta {{ $newApproved->certificate_number ?? '-' }}
                        disetujui
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Oleh: {{ $usernameApproved }} • {{ $approvedAgo }}</p>
                </div>
            </div>

            <!-- Activity Item -->
            <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-plus text-blue-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900">Pengajuan baru dari {{ $usernameSubmitted }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ $newSubmitted->certificate_number ?? '-' }} •
                        {{ $submittedAgo }}
                    </p>
                </div>
            </div>

            <!-- Activity Item -->
            <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user-plus text-purple-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900">Bidan baru terdaftar</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $newUser }} • {{ $registerAgo }}</p>
                </div>
            </div>

            <!-- Activity Item -->
            <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-times text-red-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    @if ($newRejected === null)
                        <p class="text-sm font-medium text-gray-900">Belum ada pengajuan yang ditolak</p>
                        <p class="text-xs text-gray-500 mt-1">-</p>
                    @else
                        <p class="text-sm font-medium text-gray-900">Akta
                            {{ $newRejected->certificate_number ?? '-' }}
                            ditolak</p>
                        <p class="text-xs text-gray-500 mt-1"> {{ $newRejected->rejection_reason ?? '-' }} •
                            {{ $rejectedAgo }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if ($aktaDraft > 0)
    <!-- Pending Approvals -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Pengajuan Menunggu</h3>
                <p class="text-gray-600 text-sm mt-1">{{ $aktaDraft }} akta kelahiran perlu verifikasi</p>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-hidden rounded-xl border border-gray-200">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 w-4">No.
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">No. Akta
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Nama Bayi
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Diajukan
                            Oleh
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Tanggal
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Status</th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($newSubmission as $data)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">
                                    {{ ($newSubmission->currentPage() - 1) * $newSubmission->perPage() + $loop->iteration }}
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">{{ $data->certificate_number }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">{{ $data->baby->first_name }}</div>
                                <div class="text-sm text-gray-500">{{ $data->baby->gender }} •
                                    {{ $data->baby_weight }} kg</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">{{ $data->reporter->first_name }}</div>
                                <div class="text-sm text-gray-500">{{ $data->birth_location_name }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-sm text-gray-900">{{ $data->birth_date->translatedFormat('j F Y') }}
                                </div>
                                <div class="text-xs text-gray-500">{{ $data->birth_time->translatedFormat('H:i') }}
                                    WIB</div>
                            </td>
                            <td>
                                <span class="ml-4 px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-xs font-bold">
                                    DRAFT
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <button
                                        onclick="openApprovedModal({{ $data->id }}, '{{ $data->certificate_number }}')"
                                        class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center text-green-600 hover:bg-green-200 transition-colors">
                                        <i class="fas fa-check text-sm"></i>
                                    </button>
                                    <button
                                        onclick="openRejectModal({{ $data->id }}, '{{ $data->certificate_number }}')"
                                        class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center text-red-600 hover:bg-red-200 transition-colors">
                                        <i class="fas fa-times text-sm"></i>
                                    </button>
                                    <a href="{{ route('admin.detailView', $data->id) }}"
                                        class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 hover:bg-blue-200 transition-colors">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $newSubmission->links('pagination::tailwind') }}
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
                            class="font-semibold"></span></p>
                </div>

                <!-- Form -->
                <form id="rejectForm" action="" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="REJECTED">

                    <textarea name="rejection_reason" required
                        class="w-full border border-gray-300 p-3 rounded-xl resize-none focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent h-80"
                        placeholder="Tuliskan alasan kenapa akta ditolak..."></textarea>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200">
                            Batal
                        </button>

                        <button type="submit"
                            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors duration-200">
                            Kirim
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
                    <h2 class="text-xl font-bold text-gray-900">Apakah anda yakin ingin menyetujui pengajuan akta ini?
                    </h2>
                    <p class="text-sm text-gray-600">Nomor Akta: <span id="approvedCertificateNumber"
                            class="font-semibold"></span></p>
                </div>

                <!-- Form -->
                <form id="approvedForm" action="" method="POST" class="space-y-4 text-center">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="APPROVED">

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeApprovedModal()"
                            class="px-4 py-2 bg-red-400 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors duration-200">
                            Batal
                        </button>

                        <button type="submit"
                            class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition-colors duration-200">
                            Setujui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@if ($aktaRevision > 0)
    <!-- Pending Approvals -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Pengajuan yang Telah Direvisi</h3>
                <p class="text-gray-600 text-sm mt-1">{{ $aktaRevision }} akta kelahiran perlu verifikasi</p>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-hidden rounded-xl border border-gray-200">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 w-4">No.
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">No. Akta
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Nama Bayi
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Diajukan
                            Oleh
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Tanggal
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Status</th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($newRevision as $data)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">
                                    {{ ($newRevision->currentPage() - 1) * $newRevision->perPage() + $loop->iteration }}
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">{{ $data->certificate_number }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">{{ $data->baby->first_name }}</div>
                                <div class="text-sm text-gray-500">{{ $data->baby->gender }} •
                                    {{ $data->baby_weight }} kg</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">{{ $data->reporter->first_name }}</div>
                                <div class="text-sm text-gray-500">{{ $data->birth_location_name }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-sm text-gray-900">{{ $data->birth_date->translatedFormat('j F Y') }}
                                </div>
                                <div class="text-xs text-gray-500">{{ $data->birth_time->translatedFormat('H:i') }}
                                    WIB</div>
                            </td>
                            <td>
                                <span
                                    class="ml-4 px-3 py-1 bg-yellow-500 text-white rounded-full text-xs font-bold text-center">
                                    REVISION
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <button
                                        onclick="openApprovedModal({{ $data->id }}, '{{ $data->certificate_number }}')"
                                        class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center text-green-600 hover:bg-green-200 transition-colors">
                                        <i class="fas fa-check text-sm"></i>
                                    </button>
                                    <button
                                        onclick="openRejectModal({{ $data->id }}, '{{ $data->certificate_number }}')"
                                        class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center text-red-600 hover:bg-red-200 transition-colors">
                                        <i class="fas fa-times text-sm"></i>
                                    </button>
                                    <a href="{{ route('admin.detailView', $data->id) }}"
                                        class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 hover:bg-blue-200 transition-colors">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $newSubmission->links('pagination::tailwind') }}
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
                            class="font-semibold"></span></p>
                </div>

                <!-- Form -->
                <form id="rejectForm" action="" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="REJECTED">

                    <textarea name="rejection_reason" required
                        class="w-full border border-gray-300 p-3 rounded-xl resize-none focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent h-80"
                        placeholder="Tuliskan alasan kenapa akta ditolak..."></textarea>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200">
                            Batal
                        </button>

                        <button type="submit"
                            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors duration-200">
                            Kirim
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
                    <h2 class="text-xl font-bold text-gray-900">Apakah anda yakin ingin menyetujui pengajuan akta ini?
                    </h2>
                    <p class="text-sm text-gray-600">Nomor Akta: <span id="approvedCertificateNumber"
                            class="font-semibold"></span></p>
                </div>

                <!-- Form -->
                <form id="approvedForm" action="" method="POST" class="space-y-4 text-center">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="APPROVED">

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeApprovedModal()"
                            class="px-4 py-2 bg-red-400 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors duration-200">
                            Batal
                        </button>

                        <button type="submit"
                            class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition-colors duration-200">
                            Setujui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
</main>
