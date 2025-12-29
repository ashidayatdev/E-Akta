<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="user-role" content="{{ Auth::user()->role }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Brojol Aja Klalen</title>
    @vite(['resources/css/app.css', 'resources/css/admin/admin.css', 'resources/js/app.js', 'resources/js/feature.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="{{ asset('images/logo/logo.png') }}" type="image/png">
</head>

<body class="font-inter bg-gray-50 h-screen flex overflow-hidden">
    <!-- Mobile Menu Button -->
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button id="mobileMenuButton" class="p-3 rounded-xl bg-white shadow-lg text-blue-600 border border-blue-100">
            <i class="fas fa-bars text-lg"></i>
        </button>
    </div>

    <!-- Sidebar -->
    @if(Auth::user()->role === 'admin')
        @include('components.admin.sidebar')
    @else
        @include('components.user.sidebar')
    @endif

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-h-0 lg:ml-0">
        <!-- Top Header -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
            @yield('header')
        </header>

        <!-- Main Content -->
        <main class="p-8 main-content-wrapper no-scrollbar">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>