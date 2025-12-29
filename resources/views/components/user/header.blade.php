<div class="flex items-center justify-between p-6">
    <div class="flex items-center space-x-4">
        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center">
            <i class="fas fa-stethoscope text-white text-lg"></i>
        </div>
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 text-sm">Ringkasan aktivitas hari ini</p>
        </div>
    </div>
    
    <div class="flex items-center space-x-4">
        <div class="relative">
            <a href="/user/certificates?status=PERMOHONAN"
                class="relative p-2.5 rounded-xl
              hover:bg-red-50 transition-colors
              group flex items-center justify-center">

                <!-- Bell Icon -->
                <i class="fas fa-bell text-gray-600 text-lg
                  group-hover:animate-bounce"></i>

                <!-- Badge -->
                @if ($draftCount > 0)
                    <span
                        class="absolute -top-1 -right-1
                       bg-red-500 text-white text-[10px]
                       w-5 h-5 rounded-full
                       flex items-center justify-center
                       shadow animate-pulse">
                        {{ $draftCount }}
                    </span>
                @endif
            </a>
        </div>


        <div class="relative">
            <a href="/user/certificates?status=REVISI"
                class="relative p-2.5 rounded-xl
              hover:bg-amber-50 transition-colors
              group flex items-center justify-center">

                <!-- Icon wrapper -->
                <div class="relative w-6 h-6 flex items-center justify-center">

                    <!-- Main icon -->
                    <i
                        class="fas fa-sync text-amber-500 text-lg
                      group-hover:rotate-180 transition-transform duration-300"></i>
                </div>

                <!-- Badge -->
                @if ($revisionCount > 0)
                    <span
                        class="absolute -top-1 -right-1
                       bg-amber-500 text-white text-[10px]
                       w-5 h-5 rounded-full
                       flex items-center justify-center
                       shadow animate-pulse">
                        {{ $revisionCount }}
                    </span>
                @endif
            </a>
        </div>
        
        <!-- User Menu -->
        <div class="relative">
            <details class="grup">
                <summary class="flex items-center space-x-3 p-2 rounded-xl hover:bg-gray-100 transition-colors">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <span class="font-semibold text-white text-sm">AS</span>
                    </div>
                    <div class="text-left hidden lg:block">
                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->person->first_name }}
                            {{ Auth::user()->person->last_name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->role }}</p>
                    </div>
                    <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                </summary>

                <div
                    class="absolute right-0 mt-2 w-56 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 group-open:animate-fadeIn z-10">
                    <ul class="py-1 text-sm text-gray-700">
                        <li>
                            <a href="{{ route('user.settings', Auth::user()->id) }}"
                                class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-150">Pengaturan</a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-150 w-full text-start">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </details>
        </div>
    </div>
</div>