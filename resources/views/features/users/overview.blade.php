<!-- Flash Messages -->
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
                    class="ml-auto text-green-500 hover:text-green-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
@endif

@if (session('error'))
    <div id="error-message" class="mb-6">
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm text-red-800 font-medium">
                        {{ session('error') }}
                    </p>
                </div>
                <button type="button" onclick="document.getElementById('error-message').remove()"
                    class="ml-auto text-red-500 hover:text-red-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
@endif

<!-- Breadcrumb -->
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Pengguna</h1>
            <p class="text-gray-600 mt-1">Kelola akses pengguna sistem</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.add') }}"
                class="flex items-center space-x-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 font-medium">
                <i class="fas fa-plus text-sm"></i>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>
</div>

<!-- Status Filter Buttons untuk Pengguna -->
<div class="bg-white rounded-2xl p-6 border border-gray-200 mb-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Filter Berdasarkan Status Pengguna</h3>
            <p class="text-gray-600 text-sm mt-1">Pilih status pengguna untuk melihat data spesifik</p>
        </div>
        <div class="text-sm text-gray-500">
            <i class="fas fa-users mr-1"></i>
            Total: <span class="font-bold">{{ $count }}</span> data
        </div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Admin Aktif (DEFAULT) -->
        <button
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                    {{ ($role === 'admin' && $is_active === 'true' && !$non_active_reason_filter) ||
                    (!$role && !$is_active && !$non_active_reason_filter)
                        ? 'bg-purple-50 border border-purple-200'
                        : 'bg-white border border-gray-200 hover:bg-purple-50 hover:border-purple-100' }}"
            onclick="window.location='{{ route('admin.users', ['role' => 'admin', 'is_active' => 'true']) }}'">
            <div
                class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                    {{ ($role === 'admin' && $is_active === 'true' && !$non_active_reason_filter) ||
                    (!$role && !$is_active && !$non_active_reason_filter)
                        ? 'bg-purple-100 text-purple-600'
                        : 'bg-purple-50 text-purple-500 group-hover:bg-purple-100 group-hover:text-purple-600' }}">
                <i class="fas fa-user-shield text-lg"></i>
            </div>
            <span
                class="text-sm font-medium mb-1 
                    {{ ($role === 'admin' && $is_active === 'true' && !$non_active_reason_filter) ||
                    (!$role && !$is_active && !$non_active_reason_filter)
                        ? 'text-purple-700'
                        : 'text-gray-700 group-hover:text-purple-600' }}">Admin
                Aktif</span>
            <span
                class="{{ ($role === 'admin' && $is_active === 'true' && !$non_active_reason_filter) ||
                (!$role && !$is_active && !$non_active_reason_filter)
                    ? 'bg-purple-500 text-white'
                    : 'bg-purple-100 text-purple-600 group-hover:bg-purple-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $counts['admin_active'] }}
            </span>
        </button>

        <!-- Admin Non-Aktif (oleh Admin) -->
        <button
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                    {{ $role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'not_null'
                        ? 'bg-gray-50 border border-gray-300'
                        : 'bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}"
            onclick="window.location='{{ route('admin.users', ['role' => 'admin', 'is_active' => 'false', 'non_active_reason' => 'not_null']) }}'">
            <div
                class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                    {{ $role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'not_null'
                        ? 'bg-gray-200 text-gray-700'
                        : 'bg-gray-50 text-gray-600 group-hover:bg-gray-200 group-hover:text-gray-700' }}">
                <i class="fas fa-user-slash text-lg"></i>
            </div>
            <span
                class="text-sm font-medium mb-1 
                    {{ $role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'not_null'
                        ? 'text-gray-800'
                        : 'text-gray-700 group-hover:text-gray-800' }}">Admin
                Non-Aktif</span>
            <span
                class="{{ $role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'not_null'
                    ? 'bg-gray-600 text-white'
                    : 'bg-gray-100 text-gray-600 group-hover:bg-gray-600 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $counts['admin_inactive_admin'] }}
            </span>
        </button>

        <!-- Admin Pending -->
        <button
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                    {{ $role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'NULL'
                        ? 'bg-orange-50 border border-orange-200'
                        : 'bg-white border border-gray-200 hover:bg-orange-50 hover:border-orange-100' }}"
            onclick="window.location='{{ route('admin.users', ['role' => 'admin', 'is_active' => 'false', 'non_active_reason' => 'NULL']) }}'">
            <div
                class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                    {{ $role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'NULL'
                        ? 'bg-orange-100 text-orange-600'
                        : 'bg-orange-50 text-orange-500 group-hover:bg-orange-100 group-hover:text-orange-600' }}">
                <i class="fas fa-user-clock text-lg"></i>
            </div>
            <span
                class="text-sm font-medium mb-1 
                    {{ $role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'NULL'
                        ? 'text-orange-700'
                        : 'text-gray-700 group-hover:text-orange-600' }}">Admin
                Pending</span>
            <span
                class="{{ $role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'NULL'
                    ? 'bg-orange-500 text-white'
                    : 'bg-orange-100 text-orange-600 group-hover:bg-orange-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $counts['admin_inactive_pending'] }}
            </span>
        </button>

        <!-- User Aktif -->
        <button
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                    {{ $role === 'user' && $is_active === 'true' && !$non_active_reason_filter
                        ? 'bg-teal-50 border border-teal-200'
                        : 'bg-white border border-gray-200 hover:bg-teal-50 hover:border-teal-100' }}"
            onclick="window.location='{{ route('admin.users', ['role' => 'user', 'is_active' => 'true']) }}'">
            <div
                class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                    {{ $role === 'user' && $is_active === 'true' && !$non_active_reason_filter
                        ? 'bg-teal-100 text-teal-600'
                        : 'bg-teal-50 text-teal-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                <i class="fas fa-user-md text-lg"></i>
            </div>
            <span
                class="text-sm font-medium mb-1 
                    {{ $role === 'user' && $is_active === 'true' && !$non_active_reason_filter
                        ? 'text-teal-700'
                        : 'text-gray-700 group-hover:text-teal-600' }}">User
                Aktif</span>
            <span
                class="{{ $role === 'user' && $is_active === 'true' && !$non_active_reason_filter
                    ? 'bg-teal-500 text-white'
                    : 'bg-teal-100 text-teal-600 group-hover:bg-teal-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $counts['user_active'] }}
            </span>
        </button>

        <!-- User Non-Aktif (oleh Admin) -->
        <button
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                    {{ $role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'not_null'
                        ? 'bg-red-50 border border-red-200'
                        : 'bg-white border border-gray-200 hover:bg-red-50 hover:border-red-100' }}"
            onclick="window.location='{{ route('admin.users', ['role' => 'user', 'is_active' => 'false', 'non_active_reason' => 'not_null']) }}'">
            <div
                class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                    {{ $role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'not_null'
                        ? 'bg-red-100 text-red-600'
                        : 'bg-red-50 text-red-500 group-hover:bg-red-100 group-hover:text-red-600' }}">
                <i class="fas fa-user-times text-lg"></i>
            </div>
            <span
                class="text-sm font-medium mb-1 
                    {{ $role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'not_null'
                        ? 'text-red-700'
                        : 'text-gray-700 group-hover:text-red-600' }}">User
                Non-Aktif</span>
            <span
                class="{{ $role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'not_null'
                    ? 'bg-red-500 text-white'
                    : 'bg-red-100 text-red-600 group-hover:bg-red-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $counts['user_inactive_admin'] }}
            </span>
        </button>

        <!-- User Pending -->
        <button
            class="cursor-pointer status-card group flex flex-col items-center p-4 rounded-xl transition-all duration-200
                    {{ $role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'NULL'
                        ? 'bg-yellow-50 border border-yellow-200'
                        : 'bg-white border border-gray-200 hover:bg-yellow-50 hover:border-yellow-100' }}"
            onclick="window.location='{{ route('admin.users', ['role' => 'user', 'is_active' => 'false', 'non_active_reason' => 'NULL']) }}'">
            <div
                class="w-10 h-10 rounded-lg flex items-center justify-center mb-2.5 transition-colors duration-200 
                    {{ $role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'NULL'
                        ? 'bg-yellow-100 text-yellow-600'
                        : 'bg-yellow-50 text-yellow-500 group-hover:bg-yellow-100 group-hover:text-yellow-600' }}">
                <i class="fas fa-user-clock text-lg"></i>
            </div>
            <span
                class="text-sm font-medium mb-1 
                    {{ $role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'NULL'
                        ? 'text-yellow-700'
                        : 'text-gray-700 group-hover:text-yellow-600' }}">User
                Pending</span>
            <span
                class="{{ $role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'NULL'
                    ? 'bg-yellow-500 text-white'
                    : 'bg-yellow-100 text-yellow-600 group-hover:bg-yellow-500 group-hover:text-white' }} text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $counts['user_inactive_pending'] }}
            </span>
        </button>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-2xl p-6 border border-gray-200 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h2 class="font-bold text-xl text-gray-900">
                @if (
                    ($role === 'admin' && $is_active === 'true' && !$non_active_reason_filter) ||
                        (!$role && !$is_active && !$non_active_reason_filter))
                    Data Admin Aktif
                @elseif($role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'not_null')
                    Data Admin Non-Aktif
                @elseif($role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'NULL')
                    Data Admin Pending
                @elseif($role === 'user' && $is_active === 'true' && !$non_active_reason_filter)
                    Data User Aktif
                @elseif($role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'not_null')
                    Data User Non-Aktif
                @elseif($role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'NULL')
                    Data User Pending
                @endif
            </h2>
            <p class="text-gray-600 text-sm mt-1">
                @if (
                    ($role === 'admin' && $is_active === 'true' && !$non_active_reason_filter) ||
                        (!$role && !$is_active && !$non_active_reason_filter))
                    {{ $counts['admin_active'] }} admin aktif ditemukan
                @elseif($role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'not_null')
                    {{ $counts['admin_inactive_admin'] }} admin non-aktif ditemukan
                @elseif($role === 'admin' && $is_active === 'false' && $non_active_reason_filter === 'NULL')
                    {{ $counts['admin_inactive_pending'] }} admin pending ditemukan
                @elseif($role === 'user' && $is_active === 'true' && !$non_active_reason_filter)
                    {{ $counts['user_active'] }} user aktif ditemukan
                @elseif($role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'not_null')
                    {{ $counts['user_inactive_admin'] }} user non-aktif ditemukan
                @elseif($role === 'user' && $is_active === 'false' && $non_active_reason_filter === 'NULL')
                    {{ $counts['user_inactive_pending'] }} user pending ditemukan
                @endif
            </p>
        </div>
        <!-- Search -->
        <form method="GET" action="{{ route('admin.users') }}" class="relative flex items-center">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-sliders-h text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}"
                    class="pl-10 pr-12 py-2.5 w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Cari nama atau NIK...">
            </div>

            <button type="submit"
                class="absolute right-0 w-10 top-1/2 transform -translate-y-1/2 p-2 text-gray-500 hover:text-white border border-transparent hover:border-blue-500 hover:bg-gradient-to-r hover:from-blue-500 hover:to-blue-600 rounded-lg transition-all duration-200">
                <i class="fas fa-search"></i>
            </button>

            @if ($role)
                <input type="hidden" name="role" value="{{ $role }}">
            @endif
            @if ($is_active)
                <input type="hidden" name="is_active" value="{{ $is_active }}">
            @endif
            @if ($non_active_reason_filter)
                <input type="hidden" name="non_active_reason" value="{{ $non_active_reason_filter }}">
            @endif
        </form>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Pengguna
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Email
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Role
                        </th>
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Status
                        </th>
                        @if($is_active == 'false' && $non_active_reason_filter === 'not_null')
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Alasan Non-Aktif
                        </th>
                        @endif
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @if ($users->count() > 0)
                        @foreach ($users as $data)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="py-4 px-6">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br {{ $data->role === 'admin' ? 'from-purple-500 to-purple-600' : 'from-teal-500 to-teal-600' }} rounded-xl flex items-center justify-center">
                                            <span class="font-semibold text-white text-sm">
                                                {{ strtoupper(substr($data->person->first_name ?? 'A', 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">
                                                {{ $data->person->first_name ?? 'N/A' }}
                                                {{ $data->person->last_name ?? '' }}</div>
                                            <div class="text-sm text-gray-500">{{ $data->license_number ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-gray-900">{{ $data->email }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    @if ($data->role === 'admin')
                                        <span
                                            class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium">
                                            Admin
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-teal-100 text-teal-800 rounded-full text-xs font-medium">
                                            User
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @if ($data->is_active)
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-medium">
                                            Non-Aktif
                                        </span>
                                        @if (!$data->non_active_reason)
                                            <span
                                                class="ml-2 px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-medium">
                                                Pending
                                            </span>
                                        @endif
                                    @endif
                                </td>
                                @if($is_active == 'false' && $non_active_reason_filter === 'not_null')
                                <td class="py-4 px-6">
                                    @if ($data->non_active_reason)
                                        <div class="text-sm text-gray-900 truncate max-w-xs">
                                            {{ $data->non_active_reason }}
                                        </div>
                                    @else
                                        <div class="text-sm text-gray-500 italic">
                                            {{ $data->is_active ? '-' : 'Menunggu verifikasi' }}
                                        </div>
                                    @endif
                                </td>
                                @endif
                                <td class="py-4 px-6">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('admin.users.edit', $data->id) }}"
                                            class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center text-green-600 hover:bg-green-200 transition-colors duration-200"
                                            title="Edit">
                                            <i class="fas fa-edit text-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.users.detail', $data->id) }}"
                                            class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 hover:bg-blue-200 transition-colors duration-200"
                                            title="Lihat">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="text-gray-500">
                                    <i class="fas fa-users text-4xl mb-3 text-gray-300"></i>
                                    <p class="font-medium">Tidak ada data pengguna</p>
                                    <p class="text-sm mt-1">Tidak ditemukan pengguna dengan filter yang dipilih</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($users->count() > 0)
            <div class="px-6 py-4">
                {{ $users->links('pagination::tailwind') }}
            </div>
        @endif
    </div>
</div>
