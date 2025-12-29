<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Brojol Aja Klalen')</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js', ])

    <!-- Additional CSS/JS from sections -->
    @stack('styles')
    @yield('css')
    @stack('scripts-head')

    <!-- External Stylesheets -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="{{ asset('images/logo/logo.png') }}" type="image/png">
    <style>
        /* Untuk halaman registrasi yang panjang */
.step-content {
    max-height: 60vh;
    overflow-y: auto;
    padding-right: 8px;
}

/* Custom scrollbar */
.step-content::-webkit-scrollbar {
    width: 6px;
}

.step-content::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.step-content::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.step-content::-webkit-scrollbar-thumb:hover {
    background: #555;
}
    </style>
</head>

<body class="font-inter bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 bg-white rounded-2xl shadow-2xl">

        <!-- Left Panel - Form Section -->
        <div class="p-8 md:p-12 lg:p-16">

            <!-- Header Logo -->
            <div class="text-center lg:text-left mb-8">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center space-x-3 text-gray-900 hover:text-blue-600 transition-colors duration-200">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="Brojol Aja Klalen"
                            class="w-24 h-24 object-contain rounded-lg">
                    <div>
                        <span class="text-xl font-bold tracking-tight">Brojol Aja Klalen</span>
                    </div>
                </a>
            </div>

            <!-- Main Content -->
            <main>
                @yield('content')
            </main>

        </div>

        <!-- Right Panel - Illustration Section -->
        @yield('illustration')

    </div>

    <!-- Scripts -->
    @stack('scripts')
    @yield('js')
</body>

</html>
