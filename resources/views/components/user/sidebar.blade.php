<!-- Sidebar -->
<aside id="sidebar"
    class="sidebar-bg text-white w-80 h-screen flex-shrink-0 fixed lg:relative left-0 top-0 overflow-y-auto no-scrollbar transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-40 shadow-2xl">
    <!-- Header -->
    <div class="p-8 border-b border-blue-400/30">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-user-md text-blue-600 text-xl"></i>
            </div>
            <div>
                <h1 class="font-bold text-xl">Panel Pengguna</h1>
                <p class="text-blue-100 text-sm">Sistem Akta Kelahiran</p>
            </div>
        </div>
    </div>

    <!-- User Info -->
    <div class="p-6 border-b border-blue-400/30">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="font-semibold text-white text-lg">SA</span>
                </div>
                <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-400 rounded-full border-2 border-white">
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-white truncate">{{ Auth::user()->person->first_name }}
                    {{ Auth::user()->person->last_name }}</p>
                <p class="text-blue-100 text-sm truncate">{{ Auth::user()->email }}</p>
                <p class="text-blue-200 text-xs mt-1 capitalize">{{ Auth::user()->person->profession }} Terdaftar</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="p-6 space-y-1 flex-1 overflow-y-auto no-scrollbar">

        <!-- Dashboard -->
        <a href="{{ route('user.dashboard') }}"
            class="sidebar-item group flex items-center space-x-4 px-4 py-2 rounded-2xl transition-all duration-200 hover:bg-white/10 {{ request()->is('user/dashboard') ? 'active' : '' }}">
            <div
                class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-home text-lg"></i>
            </div>
            <span class="font-medium flex-1">Dashboard</span>
        </a>
        
        <a href="{{ route('user.certificates') }}"
            class="sidebar-item group flex items-center space-x-4 px-4 py-2 rounded-2xl transition-all duration-200 hover:bg-white/10 {{ request()->is('user/certificates') ? 'active' : '' }}">
            <div
                class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-file-medical text-lg"></i>
            </div>
            <span class="font-medium flex-1">Akta Kelahiran</span>
        </a>

        <!-- Reports -->
        <a href="{{ route('user.reports') }}"
            class="sidebar-item group flex items-center space-x-4 px-4 py-2 rounded-2xl transition-all duration-200 hover:bg-white/10 {{ request()->is('user/reports') ? 'active' : '' }}">
            <div
                class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-chart-line text-lg"></i>
            </div>
            <span class="font-medium flex-1">Laporan Saya</span>
        </a>

        <!-- Laporan -->
        <a href="{{ route('user.settings', Auth::user()->id) }}"
            class="sidebar-item group flex items-center space-x-4 px-4 py-2 rounded-2xl transition-all duration-200 hover:bg-white/10 {{ request()->is('user/settings/*') ? 'active' : '' }}">
            <div
                class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fas fa-user text-lg"></i>
            </div>
            <span class="font-medium flex-1">Profile</span>
        </a>


    </nav>


    <!-- Quick Actions -->
    <div class="p-6 mt-auto">
        <div class="glass-effect rounded-2xl p-4">
            <h3 class="font-semibold text-white mb-3">Aksi Cepat</h3>
            <div class="space-y-2">
                <a href="{{ route('user.certificates.add') }}"
                    class="w-full flex items-center space-x-3 px-3 py-3 bg-white/10 rounded-xl hover:bg-white/20 transition-colors text-sm">
                    <i class="fas fa-baby"></i>
                    <span>Input Kelahiran Baru</span>
                </a>
            </div>
        </div>
    </div>
</aside>