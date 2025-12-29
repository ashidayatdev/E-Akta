<!-- Steps Indicator -->
<div class="mb-8">
    <div class="flex items-center justify-between max-w-md mx-auto lg:mx-0 mb-6">
        <!-- Step 1 -->
        <div class="flex flex-col items-center">
            <div class="step-indicator w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold">
                <i class="fas fa-check text-sm"></i>
            </div>
            <span class="text-xs mt-2 text-gray-700 font-medium">Email Terkirim</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-gray-300 mx-2"></div>

        <!-- Step 2 -->
        <div class="flex flex-col items-center">
            <div class="step-indicator w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold step-active">
                2
            </div>
            <span class="text-xs mt-2 text-gray-700 font-medium">Verifikasi OTP</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-gray-300 mx-2"></div>

        <!-- Step 3 -->
        <div class="flex flex-col items-center">
            <div class="step-indicator w-10 h-10 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center font-semibold">
                3
            </div>
            <span class="text-xs mt-2 text-gray-500">Password Baru</span>
        </div>
    </div>

    <div class="max-w-md mx-auto lg:mx-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Verifikasi OTP</h1>
        <p class="text-gray-600">Masukkan 6-digit kode yang dikirim ke email Anda</p>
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
            <span class="text-red-700 font-medium">Verifikasi Gagal:</span>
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

<!-- Email Info -->
<div class="max-w-md mx-auto lg:mx-0 mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
    <div class="flex items-center">
        <i class="fas fa-envelope text-blue-500 mr-2"></i>
        <span class="text-blue-700">
            OTP dikirim ke: <strong>{{ session('reset_email') }}</strong>
        </span>
    </div>
</div>

<!-- Form Verifikasi OTP -->
<form method="POST" action="{{ route('password.reset.verify.attempt') }}" class="space-y-6 max-w-md mx-auto lg:mx-0"
    id="verifyForm">
    @csrf

    <!-- OTP Input -->
    <div>
        <label for="otp" class="block text-sm font-medium text-gray-700 mb-2">
            Kode OTP (6 digit)
        </label>
        <input type="text" id="otp" name="otp" maxlength="6"
            class="block text-center text-lg font-bold tracking-widest w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('otp') border-red-500 @enderror"
            placeholder="123456" required autofocus autocomplete="off">
        @error('otp')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Timer & Resend -->
    <div class="text-center">
        <p class="text-gray-600 text-sm mb-2">
            Tidak menerima kode?
            <button type="button" id="resend-btn" class="cursor-pointer text-blue-600 hover:text-blue-500 font-medium ml-1">
                <span id="resend-text">Kirim ulang</span> (<span id="countdown">60</span>s)
            </button>
        </p>
        <div id="resend-status" class="mt-2 text-sm hidden"></div>
    </div>

    <!-- Buttons -->
    <div class="space-y-4">
        <button type="submit" id="verifyBtn"
            class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors shadow-lg shadow-blue-200 disabled:bg-gray-400 disabled:cursor-not-allowed">
            <i class="fas fa-check-circle mr-2"></i>
            Verifikasi OTP
        </button>

        <a href="{{ route('password.request') }}"
            class="block w-full text-center border border-gray-300 text-gray-700 py-3 px-4 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>
</form>

<!-- Hidden form untuk Resend OTP, **di luar** form utama -->
<form id="resend-form" action="{{ route('password.otp.resend') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="email" value="{{ session('reset_email') }}">
</form>

@push('scripts')
<script>
const COUNTDOWN_SECONDS = 60;
let countdownInterval = null;

window.addEventListener("load", () => {
    const resendBtn = document.getElementById("resend-btn");
    const countdownEl = document.getElementById("countdown");
    const resendText = document.getElementById("resend-text");
    const countdownContainer = document.getElementById("countdown");
    const form = document.getElementById("resend-form");

    startCountdown();

    resendBtn.addEventListener("click", async (e) => {
        e.preventDefault();
        if (resendBtn.disabled) return;

        resendBtn.disabled = true;
        resendText.textContent = "Mengirim...";
        resendBtn.classList.remove('text-blue-600');
        resendBtn.classList.add('text-gray-400');

        const resendStatus = document.getElementById("resend-status");
        resendStatus.classList.add('hidden');

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                }
            });

            const data = await response.json();
            if (!response.ok) throw new Error(data.message || "Gagal mengirim OTP");

            showStatus("Kode OTP baru telah dikirim.", "success");
            startCountdown();

        } catch (err) {
            resendBtn.disabled = false;
            resendText.textContent = "Kirim ulang kode OTP";
            resendBtn.classList.add('text-blue-600');
            resendBtn.classList.remove('text-gray-400');
            showStatus(err.message, "error");
        }
    });

    function startCountdown() {
        clearInterval(countdownInterval);
        let remaining = COUNTDOWN_SECONDS;
        resendBtn.disabled = true;
        countdownEl.textContent = remaining;
        resendText.textContent = "Kirim ulang";

        resendBtn.classList.add('text-gray-400');
        resendBtn.classList.remove('text-blue-600');

        countdownInterval = setInterval(() => {
            remaining--;
            countdownEl.textContent = remaining;

            if (remaining <= 0) {
                clearInterval(countdownInterval);
                resendBtn.disabled = false;
                countdownEl.textContent = "";
                resendText.textContent = "Kirim ulang kode OTP";
                resendBtn.classList.remove('text-gray-400');
                resendBtn.classList.add('text-blue-600');
            }
        }, 1000);
    }

    function showStatus(message, type) {
        const resendStatus = document.getElementById("resend-status");
        resendStatus.textContent = message;
        resendStatus.className = `mt-2 text-sm ${type === 'success' ? 'text-green-600' : 'text-red-600'}`;
        resendStatus.classList.remove('hidden');

        setTimeout(() => {
            resendStatus.classList.add('hidden');
        }, 5000);
    }
});
</script>
@endpush
