<div class="mb-8">
    <div class="flex items-center justify-between max-w-md mx-auto lg:mx-0 mb-6">
        <!-- Step indicators... (tetap sama) -->
    </div>

    <div class="max-w-md mx-auto lg:mx-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Verifikasi OTP</h1>
        <p class="text-gray-600">Masukkan kode verifikasi yang dikirim ke email Anda</p>
    </div>
</div>

<!-- Tampilkan Error Messages -->
@if ($errors->any())
    <div class="max-w-md mx-auto lg:mx-0 mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
            <span class="text-red-700 font-medium">Terjadi kesalahan:</span>
        </div>
        <ul class="mt-2 text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li class="flex items-center">
                    <i class="fas fa-chevron-right text-red-400 mr-2 text-xs"></i>
                    {{ $error }}
                </li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('status'))
    <div class="max-w-md mx-auto lg:mx-0 mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span class="text-green-700 font-medium">{{ session('status') }}</span>
        </div>
    </div>
@endif

<!-- Form Verifikasi OTP -->
<form id="otpVerificationForm" class="space-y-6 max-w-md mx-auto lg:mx-0" method="POST"
    action="{{ route('otp.verify') }}">
    @csrf
    <div id="step2" class="step-content">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-sms text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Verifikasi Email</h3>
            <p class="text-gray-600">
                Kami telah mengirim kode OTP ke
                <span id="email-display"
                    class="font-semibold text-blue-600">{{ session('email') ?? old('email') }}</span>
            </p>
        </div>

        <!-- OTP Input -->
        <div class="mb-4">
            <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">
            <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                Masukkan Kode OTP (6 digit)
            </label>
            <input type="text" id="code" name="code" maxlength="6"
                class="block text-center text-lg font-bold tracking-widest w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                placeholder="123456" value="{{ old('code') }}" required autofocus autocomplete="one-time-code" />

            @error('code')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Verify Button -->
        <button type="submit"
            class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors shadow-lg shadow-blue-200 mb-4"
            id="verify-btn">
            <i class="fas fa-check-circle mr-2"></i>
            Verifikasi
        </button>
    </div>
</form>

<!-- Resend OTP Section (Form Terpisah) -->
<div class="max-w-md mx-auto lg:mx-0 mt-6 pt-2">
    <div class="text-center">
        <p class="text-gray-600 text-sm mb-2">
            Tidak menerima kode?
        </p>

        <!-- Form Resend OTP yang Terpisah -->
        <form id="resend-form" method="POST" action="{{ route('otp.resend') }}">
            @csrf
            <input type="hidden" name="email" value="{{ session('email') }}">

            <!-- Tombol Resend dengan Countdown -->
            <div class="flex flex-col items-center">
                <button type="button" id="resend-btn"
                    class="cursor-pointer inline-flex items-center justify-center text-blue-600 hover:text-blue-500 font-medium disabled:text-gray-400 disabled:cursor-not-allowed transition-colors">
                    <i class="fas fa-redo-alt mr-2"></i>
                    <span id="resend-text">Kirim ulang kode OTP</span>
                    <span id="countdown-container" class="ml-1">
                        (<span id="countdown">60</span>s)
                    </span>
                </button>

                <!-- Status Resend -->
                <div id="resend-status" class="mt-2 text-sm hidden"></div>
            </div>
        </form>
    </div>
</div>

<!-- Back Button -->
<div class="max-w-md mx-auto lg:mx-0 mt-6">
    <button type="button" onclick="window.location='{{ route('register') }}'"
        class="w-full border border-gray-300 text-gray-700 py-3 px-4 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>
        Kembali ke Pendaftaran
    </button>
</div>

@push('scripts')
    <script>
        const COUNTDOWN_SECONDS = 5;
        let countdownInterval = null;
        let countdownActive = true;

        window.addEventListener("load", () => {
            const resendBtn = document.getElementById("resend-btn");
            const countdownEl = document.getElementById("countdown");
            const resendText = document.getElementById("resend-text");
            const countdownContainer = document.getElementById("countdown-container");

            // Mulai countdown saat halaman dimuat
            startCountdown(resendBtn, countdownEl, resendText, countdownContainer);

            // Event listener untuk tombol resend
            resendBtn.addEventListener("click", (e) => {
                if (!resendBtn.disabled) {
                    resendOTP(e, resendBtn, countdownEl, resendText, countdownContainer);
                }
            });
        });

        /* =========================
           COUNTDOWN
        ========================= */
        function startCountdown(resendBtn, countdownEl, resendText, countdownContainer) {
            clearInterval(countdownInterval);

            let remaining = COUNTDOWN_SECONDS;
            resendBtn.disabled = true;
            countdownActive = true;

            // Tampilkan countdown
            countdownContainer.classList.remove('hidden');
            countdownEl.textContent = remaining;
            resendText.textContent = "Kirim ulang";

            // Style saat countdown aktif
            resendBtn.classList.add('text-gray-400');
            resendBtn.classList.remove('text-blue-600', 'hover:text-blue-500');

            countdownInterval = setInterval(() => {
                remaining--;
                countdownEl.textContent = remaining;

                if (remaining <= 0) {
                    clearInterval(countdownInterval);
                    countdownActive = false;
                    resendBtn.disabled = false;

                    // Sembunyikan countdown
                    countdownContainer.classList.add('hidden');

                    // Ubah teks dan style
                    resendText.textContent = "Kirim ulang kode OTP";
                    resendBtn.classList.remove('text-gray-400');
                    resendBtn.classList.add('text-blue-600', 'hover:text-blue-500');
                }
            }, 1000);
        }

        /* =========================
           RESEND OTP
        ========================= */
        function resendOTP(event, resendBtn, countdownEl, resendText, countdownContainer) {
            event.preventDefault();

            const form = document.getElementById("resend-form");
            const resendStatus = document.getElementById("resend-status");

            // Disable tombol dan tampilkan loading
            resendBtn.disabled = true;
            resendText.textContent = "Mengirim...";
            resendBtn.classList.remove('text-blue-600');
            resendBtn.classList.add('text-gray-400');

            // Hapus status sebelumnya
            resendStatus.classList.add('hidden');

            fetch(form.action, {
                    method: "POST",
                    body: new FormData(form),
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                })
                .then(async (res) => {
                    const data = await res.json();

                    if (!res.ok) {
                        throw new Error(data.message || "Request gagal");
                    }

                    // Reset countdown
                    startCountdown(resendBtn, countdownEl, resendText, countdownContainer);

                    // Tampilkan pesan sukses
                    showResendStatus("OTP baru telah dikirim ke email Anda", "success");

                    // Tampilkan notifikasi di atas form
                    showMessage("OTP baru telah dikirim", "success");
                })
                .catch((error) => {
                    // Aktifkan kembali tombol
                    resendBtn.disabled = false;
                    resendText.textContent = "Kirim ulang kode OTP";
                    resendBtn.classList.add('text-blue-600');
                    resendBtn.classList.remove('text-gray-400');

                    // Tampilkan error
                    showResendStatus(error.message || "Gagal mengirim OTP. Coba lagi.", "error");

                    // Tampilkan notifikasi error
                    showMessage("Gagal mengirim OTP", "error");
                });
        }

        /* =========================
           STATUS RESEND (di bawah tombol)
        ========================= */
        function showResendStatus(message, type) {
            const resendStatus = document.getElementById("resend-status");

            resendStatus.textContent = message;
            resendStatus.className = `mt-2 text-sm ${
        type === "success" 
            ? "text-green-600" 
            : "text-red-600"
    }`;
            resendStatus.classList.remove("hidden");

            // Sembunyikan setelah 5 detik
            setTimeout(() => {
                resendStatus.classList.add("hidden");
            }, 5000);
        }

        /* =========================
           MESSAGE NOTIFICATION (di atas form)
        ========================= */
        function showMessage(message, type) {
            // Cek apakah sudah ada message element
            let messageDiv = document.getElementById("dynamic-message");

            if (!messageDiv) {
                messageDiv = document.createElement("div");
                messageDiv.id = "dynamic-message";
                messageDiv.className = "max-w-md mx-auto lg:mx-0 mb-4";

                const form = document.getElementById("otpVerificationForm");
                if (form) {
                    form.parentNode.insertBefore(messageDiv, form);
                }
            }

            // Set konten message
            const bgColor = type === "success" ? "bg-green-50 border-green-200" : "bg-red-50 border-red-200";
            const textColor = type === "success" ? "text-green-700" : "text-red-700";
            const icon = type === "success" ? "fa-check-circle" : "fa-exclamation-circle";
            const iconColor = type === "success" ? "text-green-500" : "text-red-500";

            messageDiv.innerHTML = `
        <div class="p-4 border rounded-lg ${bgColor}">
            <div class="flex items-center">
                <i class="fas ${icon} ${iconColor} mr-2"></i>
                <span class="${textColor} font-medium">${message}</span>
            </div>
        </div>
    `;

            // Hapus setelah 4 detik
            setTimeout(() => {
                messageDiv.remove();
            }, 4000);
        }
    </script>
@endpush

<style>
    #resend-btn {
        min-width: 180px;
        transition: all 0.3s ease;
    }

    #countdown-container {
        transition: opacity 0.3s ease;
    }

    #countdown-container.hidden {
        display: none;
    }

    #resend-status {
        transition: opacity 0.3s ease;
    }
</style>
