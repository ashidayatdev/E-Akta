<div class="mb-8">
    <div class="flex items-center justify-between max-w-md mx-auto lg:mx-0 mb-6">
        <!-- Step 1 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-gray-200 text-white flex items-center justify-center font-semibold">
                1
            </div>
            <span class="text-xs mt-2 text-gray-500 font-medium">Data Profil</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-gray-200 mx-2"></div>

        <!-- Step 2 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-gray-200 text-white flex items-center justify-center font-semibold">
                2
            </div>
            <span class="text-xs mt-2 text-gray-500">Verifikasi OTP</span>
        </div>

        <!-- Connector -->
        <div class="flex-1 h-1 bg-gray-200 mx-2"></div>

        <!-- Step 3 -->
        <div class="flex flex-col items-center">
            <div
                class="step-indicator w-10 h-10 rounded-full bg-gray-200 text-white flex items-center justify-center font-semibold step-active">
                3
            </div>
            <span class="text-xs mt-2 text-gray-500">Selesai</span>
        </div>
    </div>

    <div class="max-w-md mx-auto lg:mx-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h1>
        <p class="text-gray-600">Daftar sebagai profesional kesehatan</p>
    </div>
</div>

<div id="step3" class="step-content">
    <div class="text-center py-8">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-green-600 text-3xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-4">Pendaftaran Berhasil!</h3>
        <p class="text-gray-600 mb-6 max-w-md mx-auto">
            Akun Anda akan diaktivasi oleh Admin, harap tunggu 1 x 24 jam.
        </p>

        <div class="bg-blue-50 rounded-lg p-4 mb-6 text-left">
            <h4 class="font-semibold text-blue-900 mb-2">Langkah Selanjutnya:</h4>
            <ul class="text-sm text-blue-800 space-y-1">
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    Verifikasi email selesai
                </li>
                <li class="flex items-center">
                    <i class="fas fa-clock text-orange-500 mr-2"></i>
                    Verifikasi admin (1-2 hari kerja)
                </li>
                <li class="flex items-center">
                    <i class="fas fa-envelope text-purple-500 mr-2"></i>
                    Notifikasi via email setelah disetujui
                </li>
            </ul>
        </div>

        <a href="{{ route('login') }}"
            class="inline-block w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors shadow-lg shadow-blue-200">
            <i class="fas fa-sign-in-alt mr-2"></i>
            Masuk Sekarang
        </a>
    </div>
</div>
