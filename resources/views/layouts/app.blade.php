<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SEDAMEL') - Sistem Reservasi Restoran</title>

    {{-- Tailwind CSS via CDN (ganti dengan Vite di production) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-white shadow-sm border-b" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="SEDAMEL Logo" class="h-10 w-10 rounded-lg object-cover shadow-sm">
                    <span class="text-2xl font-bold text-gray-800 tracking-wide font-serif">SEDAMEL</span>
                    </a>
                </div>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-orange-600 transition">Beranda</a>
                    <a href="{{ route('home') }}#menu" class="text-gray-700 hover:text-orange-600 transition">Menu</a>

                    @guest
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-orange-600 transition">Login</a>
                        <a href="{{ route('register') }}"
                           class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition">
                            Daftar
                        </a>
                    @else
                        @if(auth()->user()->isPelanggan())
                            <a href="{{ route('customer.dashboard') }}" class="text-gray-700 hover:text-orange-600 transition">Dashboard</a>
                            <a href="{{ route('customer.reservasi.step1') }}"
                               class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition">
                                + Reservasi
                            </a>
                        @else
                            <a href="{{ route(auth()->user()->homeRoute()) }}"
                               class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                                Panel Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-500 hover:text-red-600 transition">Logout</button>
                        </form>
                    @endguest
                </div>

                {{-- Mobile hamburger --}}
                <div class="md:hidden flex items-center">
                    <button @click="mobileOpen = !mobileOpen" class="text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="mobileOpen" x-transition class="md:hidden bg-white border-t px-4 pb-4 space-y-2">
            <a href="{{ route('home') }}" class="block py-2 text-gray-700">Beranda</a>
            @guest
                <a href="{{ route('login') }}" class="block py-2 text-gray-700">Login</a>
                <a href="{{ route('register') }}" class="block py-2 text-orange-600 font-semibold">Daftar</a>
            @else
                @if(auth()->user()->isPelanggan())
                    <a href="{{ route('customer.dashboard') }}" class="block py-2 text-gray-700">Dashboard</a>
                    <a href="{{ route('customer.reservasi.step1') }}" class="block py-2 text-orange-600 font-semibold">+ Reservasi</a>
                @else
                    <a href="{{ route(auth()->user()->homeRoute()) }}" class="block py-2 text-indigo-600 font-semibold">Panel Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block py-2 text-red-600">Logout</button>
                </form>
            @endguest
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success') || session('error') || session('warning'))
    <div class="max-w-7xl mx-auto px-4 mt-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg" x-data="{ show: true }" x-show="show">
                <div class="flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="text-green-700">&times;</button>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg">
                {{ session('warning') }}
            </div>
        @endif
    </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-800 text-gray-300 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-lg font-semibold text-white">🍽️ SEDAMEL</p>
            <p class="text-sm mt-1">Sistem Reservasi Restoran dengan Pre-Order Menu</p>
            <p class="text-xs mt-4">&copy; {{ date('Y') }} SEDAMEL. All rights reserved.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
