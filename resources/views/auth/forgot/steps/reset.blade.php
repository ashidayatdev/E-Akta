<div class="mb-8">
    <div class="flex items-center justify-between max-w-md mx-auto lg:mx-0 mb-6">
        <!-- Step 1 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold">
                <i class="fas fa-check text-sm"></i>
            </div>
            <span class="text-xs mt-2 text-gray-700 font-medium">Email</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-green-500 mx-2"></div>

        <!-- Step 2 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold">
                <i class="fas fa-check text-sm"></i>
            </div>
            <span class="text-xs mt-2 text-gray-700 font-medium">OTP</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-green-500 mx-2"></div>

        <!-- Step 3 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold step-active">
                3
            </div>
            <span class="text-xs mt-2 text-gray-700 font-medium">Password Baru</span>
        </div>
    </div>

    <div class="max-w-md mx-auto lg:mx-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Password Baru</h1>
        <p class="text-gray-600">Buat password baru untuk akun Anda</p>
    </div>
</div>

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

<!-- Success Message (jika ada) -->
@if (session('success'))
    <div class="max-w-md mx-auto lg:mx-0 mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span class="text-green-700 font-medium">{{ session('success') }}</span>
        </div>
    </div>
@endif

<!-- Form -->
<form method="POST" action="{{ route('password.reset.attempt') }}" class="space-y-6 max-w-md mx-auto lg:mx-0"
    id="resetForm">
    @csrf

    <!-- Password -->
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
            Password Baru
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-lock text-gray-400"></i>
            </div>
            <input type="password" id="password" name="password"
                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('password') border-red-500 @enderror"
                placeholder="Minimal 8 karakter dan mengandung huruf" required autofocus autocomplete="new-password">
            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center"
                onclick="togglePassword('password')">
                <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
            </button>
        </div>
        <div class="mt-2 text-xs text-gray-500">
            <div class="space-y-1">
                <div class="flex items-center" id="lengthCheck">
                    <i class="fas fa-times text-red-500 mr-2"></i>
                    <span>Minimal 8 karakter</span>
                </div>
                <div class="flex items-center" id="letterCheck">
                    <i class="fas fa-times text-red-500 mr-2"></i>
                    <span>Mengandung minimal satu huruf</span>
                </div>
            </div>
        </div>
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
            Konfirmasi Password
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-lock text-gray-400"></i>
            </div>
            <input type="password" id="password_confirmation" name="password_confirmation"
                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                placeholder="Ketik ulang password" required autocomplete="new-password">
            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center"
                onclick="togglePassword('password_confirmation')">
                <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
            </button>
        </div>
        <div class="mt-1 text-xs text-red-500 hidden" id="passwordMatchError">
            <i class="fas fa-times mr-1"></i>Password tidak cocok
        </div>
    </div>

    <!-- Submit Button -->
    <button type="submit" id="resetBtn" disabled
        class="w-full bg-gray-300 text-gray-500 py-3 px-4 rounded-lg font-semibold cursor-not-allowed transition-colors">
        <i class="fas fa-sync-alt mr-2"></i>
        Reset Password
    </button>

    <!-- Info -->
    <div class="text-center text-sm text-gray-500 mt-4">
        <i class="fas fa-info-circle mr-1"></i>
        Setelah reset, Anda akan diarahkan ke halaman login
    </div>
</form>

<!-- JavaScript untuk Validasi Real-time -->
<script>
    // Toggle show/hide password
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.nextElementSibling.querySelector('i');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Cek apakah mengandung huruf
    function hasLetter(text) {
        return /[a-zA-Z]/.test(text);
    }

    // Update icon validasi
    function updateValidationIcon(elementId, isValid) {
        const icon = document.querySelector(`#${elementId} i`);
        const text = document.querySelector(`#${elementId} span`);
        
        if (isValid) {
            icon.classList.remove('fa-times', 'text-red-500');
            icon.classList.add('fa-check', 'text-green-500');
            text.classList.remove('text-gray-500');
            text.classList.add('text-green-600');
        } else {
            icon.classList.remove('fa-check', 'text-green-500');
            icon.classList.add('fa-times', 'text-red-500');
            text.classList.remove('text-green-600');
            text.classList.add('text-gray-500');
        }
    }

    // Validasi password
    function validatePassword() {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        const submitBtn = document.getElementById('resetBtn');
        
        // Validasi panjang (minimal 8 karakter)
        const isLengthValid = password.length >= 8;
        updateValidationIcon('lengthCheck', isLengthValid);
        
        // Validasi mengandung huruf
        const hasLetterValid = hasLetter(password);
        updateValidationIcon('letterCheck', hasLetterValid);
        
        // Validasi password match
        const passwordMatchError = document.getElementById('passwordMatchError');
        const isMatchValid = password === confirmPassword && confirmPassword !== '';
        
        if (confirmPassword !== '') {
            if (isMatchValid) {
                passwordMatchError.classList.add('hidden');
                passwordMatchError.innerHTML = '<i class="fas fa-check mr-1 text-green-500"></i>Password cocok';
                passwordMatchError.classList.remove('text-red-500', 'hidden');
                passwordMatchError.classList.add('text-green-500');
            } else {
                passwordMatchError.innerHTML = '<i class="fas fa-times mr-1"></i>Password tidak cocok';
                passwordMatchError.classList.remove('text-green-500', 'hidden');
                passwordMatchError.classList.add('text-red-500');
            }
        } else {
            passwordMatchError.classList.add('hidden');
        }
        
        // Enable/disable submit button
        if (isLengthValid && hasLetterValid && isMatchValid) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
            submitBtn.classList.add('bg-blue-600', 'text-white', 'hover:bg-blue-700', 'shadow-lg', 'shadow-blue-200', 'focus:ring-2', 'focus:ring-offset-2', 'focus:ring-blue-500');
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.remove('bg-blue-600', 'text-white', 'hover:bg-blue-700', 'shadow-lg', 'shadow-blue-200', 'focus:ring-2', 'focus:ring-offset-2', 'focus:ring-blue-500');
            submitBtn.classList.add('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
        }
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('password_confirmation');
        
        passwordField.addEventListener('input', validatePassword);
        confirmPasswordField.addEventListener('input', validatePassword);
        
        // Validasi awal
        validatePassword();
    });

    // Validasi form sebelum submit
    document.getElementById('resetForm').addEventListener('submit', function(event) {
        const password = document.getElementById('password').value;
        
        if (password.length < 8) {
            event.preventDefault();
            alert('Password harus minimal 8 karakter');
            return false;
        }
        
        if (!hasLetter(password)) {
            event.preventDefault();
            alert('Password harus mengandung minimal satu huruf');
            return false;
        }
        
        const confirmPassword = document.getElementById('password_confirmation').value;
        if (password !== confirmPassword) {
            event.preventDefault();
            alert('Password dan konfirmasi password tidak cocok');
            return false;
        }
    });
</script>

<style>
    /* Animasi untuk perubahan status */
    .fa-check, .fa-times {
        transition: all 0.3s ease;
    }
    
    /* Efek hover pada tombol aktif */
    #resetBtn:not(:disabled):hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5);
    }
    
    #resetBtn:not(:disabled):active {
        transform: translateY(0);
    }
</style>