<!-- Welcome & Quick Stats -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-2xl p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                @php
                    $greeting = match (true) {
                        now()->hour < 12 => 'Pagi',
                        now()->hour < 15 => 'Siang',
                        now()->hour < 18 => 'Sore',
                        default => 'Malam',
                    };
                @endphp
                <h2 class="text-2xl font-bold mb-2">Selamat {{ $greeting }}! 👋</h2>
                <p class="text-blue-100 text-lg">
                    {{ auth()->user()->person->first_name ?? 'User' }}
                    {{ auth()->user()->person->last_name ?? 'User' }}, siap membantu proses akta kelahiran hari ini?
                </p>
                <div class="flex items-center space-x-6 mt-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-300 rounded-full animate-pulse"></div>
                        <span class="text-blue-100">Sistem aktif</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-clock text-blue-200"></i>
                        <span class="text-blue-100">{{ $stats['pending_verification'] }} akta menunggu verifikasi</span>
                    </div>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="w-24 h-24 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-stethoscope text-3xl text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <!-- Total Submissions -->
    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Pengajuan</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_submissions'] }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-green-600 text-sm font-medium">+{{ $stats['monthly_submissions'] }}</span>
                    <span class="text-gray-500 text-sm ml-2">bulan ini</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-file-medical text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Pending -->
    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Menunggu Verifikasi</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['pending_verification'] }}</p>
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
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['approved'] }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-green-600 text-sm font-medium">{{ $stats['success_rate'] }}%</span>
                    <span class="text-gray-500 text-sm ml-2">success rate</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Rejected -->
    <div class="stat-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Ditolak</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['rejected'] }}</p>
                <div class="flex items-center mt-2">
                    <span class="text-red-600 text-sm font-medium">Perlu perbaikan</span>
                </div>
            </div>
            <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-times-circle text-red-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Recent Activity -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-8">
    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Aksi Cepat</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('user.certificates.add') }}"
                class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-300 rounded-2xl hover:border-blue-500 hover:bg-blue-50 transition-all duration-200 group cursor-pointer">
                <div
                    class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-baby text-blue-600 text-xl"></i>
                </div>
                <span class="font-medium text-gray-900 text-sm">Input Kelahiran</span>
                <span class="text-gray-500 text-xs mt-1">Buat akta baru</span>
            </a>

            <a href="{{ route('user.certificates') }}"
                class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-300 rounded-2xl hover:border-cyan-500 hover:bg-cyan-50 transition-all duration-200 group cursor-pointer">
                <div
                    class="w-12 h-12 bg-cyan-100 rounded-2xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-search text-cyan-600 text-xl"></i>
                </div>
                <span class="font-medium text-gray-900 text-sm">Riwayat Pengajuan</span>
                <span class="text-gray-500 text-xs mt-1">Data existing</span>
            </a>

            <a href="{{ route('user.reports') }}"
                class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-300 rounded-2xl hover:border-purple-500 hover:bg-purple-50 transition-all duration-200 group cursor-pointer">
                <div
                    class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-file-pdf text-purple-600 text-xl"></i>
                </div>
                <span class="font-medium text-gray-900 text-sm">Laporan</span>
                <span class="text-gray-500 text-xs mt-1">Buat laporan</span>
            </a>

            <a href="{{ route('user.settings', Auth::user()->id) }}"
                class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-300 rounded-2xl hover:border-orange-500 hover:bg-orange-50 transition-all duration-200 group cursor-pointer">
                <div
                    class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-user text-orange-600 text-xl"></i>
                </div>
                <span class="font-medium text-gray-900 text-sm">Profile</span>
                <span class="text-gray-500 text-xs mt-1">Kelola profil</span>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-2xl p-6 border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Aktivitas Terkini</h3>
        </div>
        <div class="space-y-4">
            @forelse($recentActivities as $activity)
                <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                    <div
                        class="w-10 h-10 bg-{{ $activity['color'] }}-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}-600"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ $activity['message'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            Bayi: {{ $activity['baby_name'] }} • {{ $activity['time'] }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500 text-sm">Belum ada aktivitas terbaru</p>
                    <a href="{{ route('user.certificates.add') }}"
                        class="text-blue-600 hover:text-blue-700 text-sm font-medium mt-2 inline-block">
                        Buat pengajuan pertama
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
