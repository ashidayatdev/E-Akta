<!-- Breadcrumb -->
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan & Analitik</h1>
            <p class="text-gray-600 mt-1">Analisis data dan laporan sistem akta kelahiran</p>
        </div>
    </div>
</div>

<!-- Key Metrics -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <!-- Total Pengajuan -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Pengajuan</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalSubmissions) }}</p>
                <div class="flex items-center mt-2">
                    <span
                        class="{{ $growthData['trend'] == 'up' ? 'text-green-600' : 'text-red-600' }} text-sm font-medium flex items-center">
                        <i class="fas fa-arrow-{{ $growthData['trend'] == 'up' ? 'up' : 'down' }} text-xs mr-1"></i>
                        {{ $growthData['growth'] }}%
                    </span>
                    <span class="text-gray-500 text-sm ml-2">vs periode lalu</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-file-alt text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Disetujui -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Disetujui</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($approvedCount) }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-green-600 text-sm font-medium">{{ $approvalRate }}%</span>
                    <span class="text-gray-500 text-sm ml-2">success rate</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Ditolak -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Ditolak</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($rejectedCount) }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-red-600 text-sm font-medium">{{ $rejectionRate }}%</span>
                    <span class="text-gray-500 text-sm ml-2">rejection rate</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-times-circle text-red-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Rata-rata Proses -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Rata-rata Proses</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $avgProcessingTime }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-green-600 text-sm font-medium flex items-center">
                        <i class="fas fa-arrow-down text-xs mr-1"></i>
                        -0.5 hari
                    </span>
                    <span class="text-gray-500 text-sm ml-2">lebih cepat</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-clock text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

@if (Auth::user()->role === 'admin')
    <!-- Detailed Reports -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Top Performers -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Top 5 Rumah Sakit/Klinik</h3>
            <div class="space-y-4">
                @forelse($topHospitals as $hospital)
                    <div
                        class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-hospital text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $hospital['name'] }}</p>
                                <p class="text-sm text-gray-500">{{ $hospital['submissions'] }} pengajuan</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">{{ $hospital['approved'] }} disetujui</p>
                            <p class="text-sm text-green-600">{{ $hospital['rate'] }}% success rate</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-hospital text-3xl mb-3 text-gray-400"></i>
                        <p>Tidak ada data rumah sakit/klinik</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Distribusi Tipe Lokasi Kelahiran -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Distribusi Tipe Lokasi Kelahiran</h3>
            <div class="space-y-4">
                @forelse($locationTypeDistribution as $location)
                    <div
                        class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-purple-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $location['type'] }}</p>
                                <p class="text-sm text-gray-500">{{ $location['count'] }} kelahiran</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">{{ $location['percentage'] }}%</p>
                            <p class="text-sm text-purple-600">dari total</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-map-marker-alt text-3xl mb-3 text-gray-400"></i>
                        <p>Tidak ada data lokasi kelahiran</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endif

<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <!-- Quick Actions for Admin -->
    <div class="grid grid-cols-1 gap-6 mb-8">
        <!-- Generate Custom Report -->
        <div class="bg-white rounded-2xl p-6 border border-blue-200">
            <h3 class="text-lg font-semibold text-blue-900 mb-4">Laporan Custom</h3>
            <form
                action="{{ Auth::user()->role === 'admin' ? route('admin.reports.generate') : route('user.reports.generate') }}"
                method="POST">
                @csrf
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                            <input type="date" name="start_date" value="{{ now()->subMonth()->format('Y-m-d') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                            <input type="date" name="end_date" value="{{ now()->format('Y-m-d') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                        <select name="report_type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="detailed">Detail Lengkap</option>
                            <option value="summary">Ringkasan</option>
                            <option value="monthly">Bulanan</option>
                        </select>
                    </div>
                    <button type="submit"
                        class="cursor-pointer font-bold text-[18px] w-full h-[48px] bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                        Generate Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                        No. Akta
                    </th>
                    <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                        Nama Bayi
                    </th>
                    <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                        Instansi
                    </th>
                    <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                        Tanggal
                    </th>
                    <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                        Status
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($detailedData as $data)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="py-4 px-6">
                            <div class="font-medium text-gray-900 whitespace-nowrap">{{ $data->certificate_number }}
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-gray-900">
                                {{ $data->baby->first_name }} {{ $data->baby->last_name }}
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="text-gray-900">{{ $data->birth_location_name }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="text-sm text-gray-900">{{ $data->created_at->format('d M Y') }}</div>
                        </td>
                        <td class="py-4 px-6">
                            @if ($data->status === 'DRAFT')
                                <span class="px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-xs font-bold">
                                    DRAFT
                                </span>
                            @elseif ($data->status === 'SUBMITTED')
                                <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-xs font-bold">
                                    SUBMITTED
                                </span>
                            @elseif ($data->status === 'UNDER_REVIEW')
                                <span class="px-3 py-1 bg-violet-500 text-white rounded-full text-xs font-bold">
                                    UNDER REVIEW
                                </span>
                            @elseif ($data->status === 'REVISION')
                                <span class="px-3 py-1 bg-yellow-500 text-white rounded-full text-xs font-bold">
                                    REVISION
                                </span>
                            @elseif ($data->status === 'APPROVED')
                                <span class="px-3 py-1 bg-blue-500 text-white rounded-full text-xs font-bold">
                                    APPROVED
                                </span>
                            @elseif ($data->status === 'REJECTED')
                                <span class="px-3 py-1 bg-red-500 text-white rounded-full text-xs font-bold">
                                    REJECTED
                                </span>
                            @elseif ($data->status === 'COMPLETED')
                                <span class="px-3 py-1 bg-green-500 text-white rounded-full text-xs font-bold">
                                    COMPLETED
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-3 text-gray-400"></i>
                            <p>Tidak ada data untuk periode yang dipilih</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="border-t border-gray-200 px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-sm text-gray-700">
                Menampilkan {{ $detailedData->firstItem() ?? 0 }}-{{ $detailedData->lastItem() ?? 0 }} dari
                {{ $detailedData->total() }} hasil
            </div>
            <div class="flex items-center space-x-1">
                {{ $detailedData->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function filterTable(status) {
            const url = new URL(window.location.href);
            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }
            window.location.href = url.toString();
        }
    </script>
@endpush
