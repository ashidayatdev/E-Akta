<div class="max-w-md mx-auto lg:mx-0">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            Selamat Datang Kembali
        </h1>
        <p class="text-gray-600">Masuk ke akun Anda untuk melanjutkan</p>
    </div>

    @if (session('status') || session('error'))
        <div
            class="relative px-4 py-3 mb-4 rounded-md transition-all duration-300 
                @if (session('status')) bg-green-50 border border-green-200 text-green-800 
                @else bg-red-50 border border-red-200 text-red-800 @endif
                alert-notification">
            <div class="flex justify-between items-start">
                <div class="flex items-center">
                    <!-- Icon -->
                    <div class="flex-shrink-0 mr-3">
                        @if (session('status'))
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                        @else
                            <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                        @endif
                    </div>

                    <!-- Message -->
                    <div class="flex-1">
                        <p class="text-sm font-medium">
                            {{ session('status') ?: session('error') }}
                        </p>
                    </div>
                </div>

                <!-- Close Button -->
                <button type="button" onclick="this.parentElement.parentElement.remove()"
                    class="flex-shrink-0 ml-4 inline-flex text-gray-400 hover:text-gray-600 focus:outline-none focus:text-gray-600 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <form class="space-y-6" method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Input -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Alamat Email
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="anda@email.com" required />
            </div>
        </div>

        <!-- Password Input -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Kata Sandi
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium">
                    Lupa kata sandi?
                </a>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="password" name="password"
                    class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Masukkan kata sandi" required />
                <button type="button" class="cursor-pointer absolute inset-y-0 right-0 pr-3 flex items-center"
                    onclick="togglePassword()">
                    <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                </button>
            </div>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input type="checkbox" id="remember"
                class="cursor-pointer w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" name="remember" />
            <label for="remember" class="ml-2 text-sm text-gray-700">
                Ingat saya
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit"
            class="cursor-pointer w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors shadow-lg shadow-blue-200">
            <i class="fas fa-sign-in-alt mr-2"></i>
            Masuk ke Akun
        </button>

        <!-- Register Link -->
        {{-- <div class="text-center">
            <p class="text-gray-600">
                Belum punya akun?
                <a href="/register" class="font-semibold text-blue-600 hover:text-blue-500 transition-colors">
                    Daftar sekarang
                </a>
            </p>
        </div> --}}
    </form>
</div>
