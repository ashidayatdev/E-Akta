<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Akta - Layanan Akta Kelahiran Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="{{ asset('images/logo/logo.png') }}" type="image/png">
    <style>
        .hero-bg {
            background: linear-gradient(to bottom, #ffffff 0%, #ffffff 50%, #ffffff 100%);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .step-card {
            transition: all 0.3s ease;
        }

        .step-card:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body class="font-inter bg-white">
    <!-- Navigation -->
    <nav class="bg-white sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo/disdukcapil.png') }}" alt="E-Akta"
                        class="w-42 h-42 object-contain">
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-300">Tentang</a>
                    <a href="#how-it-works"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-300">Cara
                        Kerja</a>
                    <a href="#contact"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-300">Kontak</a>
                </div>

                <!-- CTA Buttons -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('login') }}"
                        class="px-4 sm:px-5 py-2 text-sm sm:text-base rounded-lg border-2 border-blue-600 text-blue-600 font-semibold hover:bg-blue-50 transition-all duration-300">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-4 sm:px-5 py-2 text-sm sm:text-base rounded-lg border-2 border-transparent bg-origin-border bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-semibold shadow-md hover:shadow-lg transition-all duration-300">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section - GAMBAR DI KIRI -->
    <section class="hero-bg overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <!-- Hero Image - DI KIRI -->
                <div class="order-1">
                    <div class="relative">
                        <!-- Main Image Container -->
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logo/logo.png') }}" alt="E-Akta"
                                class="w-[420px] h-auto object-contain">
                        </div>

                        <!-- Badges -->
                        <div
                            class="absolute -top-3 -right-3 bg-gradient-to-r from-green-500 to-emerald-400 text-white px-4 py-2 rounded-full shadow-lg flex items-center">
                            <i class="fas fa-bolt mr-2"></i>Proses Cepat
                        </div>
                        <div
                            class="absolute -bottom-3 -left-3 bg-gradient-to-r from-purple-500 to-violet-400 text-white px-4 py-2 rounded-full shadow-lg flex items-center">
                            <i class="fas fa-mobile-alt mr-2"></i>Mobile Friendly
                        </div>
                    </div>
                </div>

                <!-- Hero Content - DI KANAN -->
                <div class="order-2 text-center lg:text-left">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                        <span class="block">Akta Kelahiran</span>
                        <span class="text-blue-600">Digital & Cepat</span>
                    </h1>

                    <p class="text-lg md:text-xl text-gray-600 mb-8 leading-relaxed">
                        Pelayanan penerbitan dokumen Kartu Keluarga, Akta Kelahiran dan Kartu Identitas Anak (KIA)
                        bekerja sama dengan Praktik Mandiri Bidan di wilayah Kota Cirebon
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="/login"
                            class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white px-8 py-4 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 shadow-lg flex items-center justify-center">
                            <i class="fas fa-rocket mr-3"></i>
                            Mulai Sekarang - Gratis
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Fitur Unggulan untuk
                    <span class="text-blue-600">Profesional Kesehatan</span>
                </h2>
                <p class="text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">
                    Dirancang khusus untuk memudahkan bidan dan dokter dalam mengajukan akta kelahiran pasien
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="bg-white rounded-2xl p-8 border border-gray-100 hover:border-blue-300 transition-all duration-300 feature-card shadow-sm">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-xl flex items-center justify-center mb-6 shadow-md">
                        <i class="fas fa-search text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pencarian Data Otomatis</h3>
                    <p class="text-gray-600 mb-4">
                        Input NIK dan sistem akan mengisi data secara otomatis. Tidak perlu input berulang untuk data
                        yang sama.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Auto-fill data orang tua
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Validasi NIK real-time
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Database terpusat
                        </li>
                    </ul>
                </div>

                <!-- Feature 2 -->
                <div
                    class="bg-white rounded-2xl p-8 border border-gray-100 hover:border-green-300 transition-all duration-300 feature-card shadow-sm">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-green-600 to-emerald-500 rounded-xl flex items-center justify-center mb-6 shadow-md">
                        <i class="fas fa-file-medical text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Formulir Terintegrasi</h3>
                    <p class="text-gray-600 mb-4">
                        Semua data kelahiran dalam satu formulir digital yang lengkap dan mudah diisi.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Data bayi & orang tua
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Informasi kelahiran lengkap
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Upload dokumen digital
                        </li>
                    </ul>
                </div>

                <!-- Feature 3 -->
                <div
                    class="bg-white rounded-2xl p-8 border border-gray-100 hover:border-purple-300 transition-all duration-300 feature-card shadow-sm">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-purple-600 to-violet-500 rounded-xl flex items-center justify-center mb-6 shadow-md">
                        <i class="fas fa-tasks text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Tracking Real-time</h3>
                    <p class="text-gray-600 mb-4">
                        Pantau status pengajuan akta secara real-time dari proses hingga selesai.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Notifikasi progress
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Estimasi waktu penyelesaian
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            History lengkap
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Cara Kerja yang
                    <span class="text-blue-600">Sederhana</span>
                </h2>
                <p class="text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">
                    Akses khusus untuk tenaga kesehatan terdaftar - hanya 4 langkah mudah
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Step 1 -->
                <div class="text-center step-card">
                    <div class="relative mb-6">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-full flex items-center justify-center mx-auto shadow-lg">
                            <i class="fas fa-key text-white text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Login Akun</h3>
                    <p class="text-gray-600">
                        Masuk dengan akun profesional Anda yang sudah terdaftar dan diverifikasi
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center step-card">
                    <div class="relative mb-6">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-green-600 to-emerald-500 rounded-full flex items-center justify-center mx-auto shadow-lg">
                            <i class="fas fa-edit text-white text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Input Data</h3>
                    <p class="text-gray-600">
                        Isi formulir digital dengan data lengkap bayi, orang tua, dan saksi
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center step-card">
                    <div class="relative mb-6">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-purple-600 to-violet-500 rounded-full flex items-center justify-center mx-auto shadow-lg">
                            <i class="fas fa-file-upload text-white text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Upload Dokumen</h3>
                    <p class="text-gray-600">
                        Unggah dokumen pendukung seperti KK, KTP, dan surat keterangan lahir
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="text-center step-card">
                    <div class="relative mb-6">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-orange-600 to-amber-500 rounded-full flex items-center justify-center mx-auto shadow-lg">
                            <i class="fas fa-check-circle text-white text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Proses & Tracking</h3>
                    <p class="text-gray-600">
                        Pantau status pengajuan dan dapatkan notifikasi ketika akta siap
                    </p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-12" id="contact">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-start gap-8 md:gap-16">
                <!-- Company -->
                <div class="md:w-1/2">
                    <div class="flex items-center space-x-4 mb-6">
                        <img src="{{ asset('images/logo/logo.png') }}" alt="E-Akta"
                            class="w-12 h-12 object-contain rounded-lg">
                        <div>
                            <h3 class="text-xl font-bold">E-Akta</h3>
                            <span class="text-sm text-cyan-300">Layanan Kelahiran Digital</span>
                        </div>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed max-w-xl">
                        Pelayanan penerbitan dokumen Kartu Keluarga, Akta Kelahiran dan Kartu Identitas Anak (KIA)
                        bekerja sama dengan Praktik Mandiri Bidan di wilayah Kota Cirebon.
                    </p>
                </div>

                <!-- Contact -->
                <div class="md:w-1/2 md:pl-8">
                    <div class="inline-block">
                        <h4 class="font-semibold text-lg mb-6 text-white border-l-4 border-cyan-400 pl-3">Kontak Kami
                        </h4>
                        <div class="space-y-4 text-gray-300">
                            <a href="mailto:hello@eakta.id"
                                class="flex items-center hover:text-cyan-300 transition-colors duration-300 group">
                                <div
                                    class="w-8 h-8 bg-blue-900/50 rounded-full flex items-center justify-center mr-3 group-hover:bg-blue-800 transition-colors">
                                    <i class="fas fa-envelope text-cyan-400 text-sm"></i>
                                </div>
                                hello@eakta.id
                            </a>
                            <div class="flex items-center hover:text-cyan-300 transition-colors duration-300">
                                <div class="w-8 h-8 bg-blue-900/50 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-phone text-cyan-400 text-sm"></i>
                                </div>
                                (021) 1234-5678
                            </div>
                            <div class="flex items-center hover:text-cyan-300 transition-colors duration-300">
                                <div class="w-8 h-8 bg-blue-900/50 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-map-marker-alt text-cyan-400 text-sm"></i>
                                </div>
                                Kota Cirebon, Jawa Barat
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2025 E-Akta. Seluruh hak cipta dilindungi.</p>
                <p class="mt-2 text-xs text-gray-500">Terintegrasi dengan Dinas Dukcapil Kota Cirebon</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-lg');
            } else {
                nav.classList.remove('shadow-lg');
            }
        });
    </script>
</body>

</html>
