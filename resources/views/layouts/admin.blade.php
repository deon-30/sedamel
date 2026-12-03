<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - SEDAMEL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen" x-data="{ sidebarOpen: true }">

    <div class="flex">
        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'w-64' : 'w-16'" class="bg-indigo-900 min-h-screen text-white transition-all duration-300 flex flex-col">
    <div class="p-4 border-b border-indigo-700 flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10 rounded-lg object-cover">
            <div x-show="sidebarOpen">
        <h1 class="text-xl font-bold font-serif tracking-wider text-amber-200">SEDAMEL</h1>
        <p class="text-xs text-indigo-300">Admin Panel</p>
            </div>
    </div>

            <nav class="flex-1 py-4 space-y-1">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard',      'icon' => '📊', 'label' => 'Dashboard', 'section' => 'admin'],
                        ['route' => 'admin.reservasi.index', 'icon' => '📋', 'label' => 'Reservasi', 'section' => 'kasir'],
                        ['route' => 'admin.kitchen.index',   'icon' => '👨‍🍳', 'label' => 'Kitchen', 'section' => 'dapur'],
                        ['route' => 'admin.pembayaran.index','icon' => '💰', 'label' => 'Pembayaran', 'section' => 'kasir'],
                        ['route' => 'admin.meja.index',      'icon' => '🪑', 'label' => 'Meja', 'section' => 'admin'],
                        ['route' => 'admin.kategori.index',  'icon' => '📂', 'label' => 'Kategori Menu', 'section' => 'admin'],
                        ['route' => 'admin.menu.index',      'icon' => '🍕', 'label' => 'Menu', 'section' => 'admin'],
                        ['route' => 'admin.sesi.index',      'icon' => '🕐', 'label' => 'Sesi Operasional', 'section' => 'admin'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @continue(! auth()->user()->canAccessPanel($item['section']))
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center px-4 py-3 hover:bg-indigo-800 transition
                              {{ request()->routeIs($item['route'].'*') ? 'bg-indigo-800 border-r-4 border-orange-400' : '' }}">
                        <span class="text-lg">{{ $item['icon'] }}</span>
                        <span x-show="sidebarOpen" class="ml-3 text-sm">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-indigo-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center text-indigo-300 hover:text-white transition w-full">
                        <span>🚪</span>
                        <span x-show="sidebarOpen" class="ml-3 text-sm">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col">
            {{-- Top bar --}}
            <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h2 class="text-lg font-semibold text-gray-700">@yield('page-title', 'Dashboard')</h2>
                </div>
                <div class="text-sm text-gray-500">
                    Halo, <span class="font-medium text-gray-700">{{ auth()->user()->username }}</span>
                    <span class="ml-2 px-2 py-1 bg-indigo-100 text-indigo-700 rounded text-xs uppercase">{{ auth()->user()->role }}</span>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if(session('success') || session('error'))
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
            @endif

            {{-- Page Content --}}
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
