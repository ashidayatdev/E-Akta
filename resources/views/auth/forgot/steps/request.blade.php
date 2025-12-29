<!-- Steps Indicator -->
<div class="mb-8">
    <div class="flex items-center justify-between max-w-md mx-auto lg:mx-0 mb-6">
        <!-- Step 1 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold step-active">
                1
            </div>
            <span class="text-xs mt-2 text-gray-700 font-medium">Masukkan Email</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-gray-300 mx-2"></div>

        <!-- Step 2 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center font-semibold">
                2
            </div>
            <span class="text-xs mt-2 text-gray-500">Verifikasi OTP</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-gray-300 mx-2"></div>

        <!-- Step 3 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center font-semibold">
                3
            </div>
            <span class="text-xs mt-2 text-gray-500">Password Baru</span>
        </div>
    </div>

    <div class="max-w-md mx-auto lg:mx-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Lupa Password?</h1>
        <p class="text-gray-600">Masukkan email Anda untuk menerima kode OTP</p>
    </div>
</div>

<!-- Status Messages -->
@if (session('status'))
    <div class="max-w-md mx-auto lg:mx-0 mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span class="text-green-700 font-medium">{{ session('status') }}</span>
        </div>
    </div>
@endif

<!-- Error Messages -->
@if ($errors->any())
    <div class="max-w-md mx-auto lg:mx-0 mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
        <div class="flex items-center mb-2">
            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
            <span class="text-red-700 font-medium">Perhatian:</span>
        </div>
        <ul class="text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li class="flex items-center mt-1">
                    <i class="fas fa-chevron-right text-red-400 mr-2 text-xs"></i>
                    {{ $error }}
                </li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Form -->
<form method="POST" action="{{ route('password.request.send') }}" class="space-y-6 max-w-md mx-auto lg:mx-0"
    id="requestForm">
    @csrf

    <!-- Email Input -->
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
            Alamat Email Terdaftar
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-envelope text-gray-400"></i>
            </div>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-500 @enderror"
                placeholder="contoh@email.com" required autofocus autocomplete="email">
        </div>
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Submit Button -->
    <button type="submit" id="submitBtn"
        class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors shadow-lg shadow-blue-200">
        <i class="fas fa-paper-plane mr-2"></i>
        Kirim Kode OTP
    </button>

    <!-- Back to Login -->
    <div class="text-center mt-8 pt-6 border-t border-gray-200">
        <p class="text-gray-600">
            Ingat password Anda?
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-500 transition-colors">
                Masuk di sini
            </a>
        </p>
    </div>
</form>


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const form = document.getElementById('requestForm');
            const submitBtn = document.getElementById('submitBtn');

            form.addEventListener('submit', function(e) {
                // Validasi email dulu
                const emailInput = document.getElementById('email');
                const email = emailInput.value.trim();

                if (!email) {
                    e.preventDefault();
                    return;
                }

                // Tampilkan loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim OTP...';
            });
        });
    </script>
@endpush
