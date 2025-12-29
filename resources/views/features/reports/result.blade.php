<!-- Header -->
<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hasil Laporan Custom</h1>
            <p class="text-gray-600 mt-1">
                Periode: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }} |
                Jenis: {{ ucfirst($request->report_type) }}
            </p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route( Auth::user()->role === 'admin' ? 'admin.reports' : 'user.reports') }}"
                    class="cursor-pointer flex items-center space-x-2 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors duration-200 font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <span>Kembali</span>
                </a>
            <form action="{{ route( Auth::user()->role === 'admin' ? 'admin.reports.export.pdf' : 'user.reports.export.pdf') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="start_date" value="{{ $request->start_date }}">
                <input type="hidden" name="end_date" value="{{ $request->end_date }}">
                <input type="hidden" name="report_type" value="{{ $request->report_type }}">
                <input type="hidden" name="status" value="{{ $request->status }}">
                <button type="submit"
                    class="cursor-pointer flex items-center space-x-2 px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors duration-200 font-medium">
                    <i class="fas fa-file-pdf text-sm"></i>
                    <span>Export PDF</span>
                </button>
            </form>

            <form action="{{ route( Auth::user()->role === 'admin' ? 'admin.reports.export.excel' : 'user.reports.export.excel') }}" method="POST" id="excelExportForm"
                onsubmit="console.log('Excel form submitted')">
                @csrf
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">
                <input type="hidden" name="report_type" value="{{ $request->report_type ?? 'detailed' }}">
                <input type="hidden" name="status" value="{{ $request->status ?? 'all' }}">

                <button type="submit"
                    class="cursor-pointer w-full flex items-center justify-center space-x-2 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fas fa-file-excel"></i>
                    <span>Export Excel</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Summary Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-6 mb-8">
    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Data</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $reportData['total_records'] }}</p>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-file-alt text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Menunggu</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $reportData['pending_count'] }}</p>
            </div>
            <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-clock text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Disetujui</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $reportData['approved_count'] }}</p>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Ditolak</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $reportData['rejected_count'] }}</p>
            </div>
            <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-times-circle text-red-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Selesai</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $reportData['completed_count'] }}</p>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-flag-checkered text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- User Performance -->
<div class="bg-white rounded-2xl p-6 border border-gray-200 mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-6">Performance Semua User</h3>
    <div class="overflow-x-auto">
        <table class="w-full min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama User
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profesi
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disetujui
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Menunggu
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ditolak
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Success
                        Rate</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($reportData['summary_by_user'] as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $user['user_name'] }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 capitalize">{{ $user['profession'] }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $user['total'] }}</td>
                        <td class="px-4 py-3 text-sm text-green-600">{{ $user['approved'] }}</td>
                        <td class="px-4 py-3 text-sm text-orange-600">{{ $user['pending'] }}</td>
                        <td class="px-4 py-3 text-sm text-red-600">{{ $user['rejected'] }}</td>
                        <td class="px-4 py-3 text-sm font-medium">
                            @php
                                $successRate =
                                    $user['total'] > 0 ? round(($user['approved'] / $user['total']) * 100, 1) : 0;
                            @endphp
                            <span
                                class="{{ $successRate >= 80 ? 'text-green-600' : ($successRate >= 60 ? 'text-orange-600' : 'text-red-600') }}">
                                {{ $successRate }}%
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
