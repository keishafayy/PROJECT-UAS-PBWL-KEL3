<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Katering Rasa Nusantara'))</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN Play) with customized theme for modern culinary/catering vibe -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                        },
                        culinary: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js for interactive UI toggles (dropdowns, mobile sidebar, dismissible alerts) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>

    @stack('styles')
</head>
<body class="h-full antialiased text-slate-800 bg-slate-50" x-data="{ mobileSidebarOpen: false }">

    <div class="min-h-full flex flex-col lg:flex-row">

        <!-- =============================================================== -->
        <!-- MOBILE SIDEBAR BACKDROP & DRAWER                               -->
        <!-- =============================================================== -->
        <div x-cloak
             x-show="mobileSidebarOpen" 
             class="fixed inset-0 z-50 lg:hidden" 
             role="dialog" 
             aria-modal="true">
            <!-- Backdrop -->
            <div x-show="mobileSidebarOpen"
                 x-transition:enter="transition-opacity ease-linear duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileSidebarOpen = false"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            <!-- Off-canvas panel -->
            <div x-show="mobileSidebarOpen"
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-white shadow-2xl border-r border-slate-100">
                
                <!-- Close Button -->
                <div class="absolute right-0 top-0 -mr-12 pt-4">
                    <button type="button" 
                            @click="mobileSidebarOpen = false" 
                            class="ml-1 flex h-10 w-10 items-center justify-center rounded-full text-white hover:bg-white/20 focus:outline-none">
                        <span class="sr-only">Tutup sidebar</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile Navigation Content -->
                <div class="flex flex-col h-full overflow-y-auto">
                    @include('layouts.partials.sidebar-content')
                </div>
            </div>
        </div>

        <!-- =============================================================== -->
        <!-- DESKTOP STATIC SIDEBAR                                          -->
        <!-- =============================================================== -->
        <aside class="hidden lg:flex lg:w-72 lg:flex-col lg:fixed lg:inset-y-0 bg-white border-r border-slate-200 z-30">
            <div class="flex flex-col h-full">
                @include('layouts.partials.sidebar-content')
            </div>
        </aside>

        <!-- =============================================================== -->
        <!-- MAIN CONTENT WRAPPER                                            -->
        <!-- =============================================================== -->
        <div class="lg:pl-72 flex flex-col flex-1 min-w-0">

            <!-- Top Header Navbar -->
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-x-4 border-b border-slate-200 bg-white/95 backdrop-blur px-4 sm:px-6 lg:px-8 shadow-sm justify-between">
                
                <!-- Left: Mobile Toggle & Page Title -->
                <div class="flex items-center gap-x-3">
                    <button type="button" 
                            @click="mobileSidebarOpen = true"
                            class="-m-2.5 p-2.5 text-slate-700 hover:text-slate-900 lg:hidden rounded-lg hover:bg-slate-100 transition">
                        <span class="sr-only">Buka menu navigasi</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="hidden sm:block">
                        @if(isset($header))
                            {{ $header }}
                        @else
                            <h1 class="text-lg font-bold text-slate-900">
                                @yield('page_title', 'Sistem Katering & Pemesanan')
                            </h1>
                            <p class="text-xs text-slate-500">@yield('page_subtitle', 'Kelola pesanan jadwal katering harian Anda')</p>
                        @endif
                    </div>
                </div>

                <!-- Right: Quick Actions & User Profile -->
                <div class="flex items-center gap-x-3 sm:gap-x-4">
                    
                    <!-- Quick link: Katalog Publik -->
                    <a href="{{ route('katalog.index') }}" 
                       class="inline-flex items-center gap-x-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 shadow-sm transition">
                        <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="hidden md:inline">Katalog Menu</span>
                    </a>

                    @auth
                        <!-- User Dropdown (Alpine.js) -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button type="button" 
                                    @click="open = !open"
                                    class="flex items-center gap-x-3 p-1.5 rounded-full hover:bg-slate-100 transition focus:outline-none">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-amber-500 to-culinary-500 text-white font-bold text-sm flex items-center justify-center shadow-sm">
                                    {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="hidden md:flex flex-col text-left">
                                    <span class="text-xs font-semibold text-slate-800 truncate max-w-[120px]">
                                        {{ auth()->user()->nama ?? auth()->user()->name }}
                                    </span>
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500">
                                        {{ auth()->user()->role ?? 'Pelanggan' }}
                                    </span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown menu -->
                            <div x-cloak
                                 x-show="open" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 z-50 mt-2.5 w-56 origin-top-right rounded-xl bg-white p-1.5 shadow-lg ring-1 ring-slate-900/10 focus:outline-none">
                                
                                <div class="px-3 py-2 border-b border-slate-100">
                                    <p class="text-xs text-slate-500">Masuk sebagai</p>
                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                <a href="{{ route('profile.edit') }}" 
                                   class="flex items-center gap-x-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Edit Profil
                                </a>

                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full flex items-center gap-x-2.5 rounded-lg px-3 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition text-left">
                                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Keluar (Logout)
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- Guest Auth Buttons -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" 
                               class="text-xs font-semibold text-slate-700 hover:text-slate-900 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" 
                               class="text-xs font-semibold text-white bg-culinary-600 hover:bg-culinary-700 px-3 py-1.5 rounded-lg shadow-sm transition">
                                Daftar
                            </a>
                        </div>
                    @endauth

                </div>
            </header>

            <!-- Main Page Body -->
            <main class="flex-1 py-6 px-4 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">

                <!-- =============================================================== -->
                <!-- ALERT & NOTIFICATION SYSTEM                                    -->
                <!-- =============================================================== -->
                <div class="space-y-4 mb-6">
                    
                    <!-- SUCCESS ALERT -->
                    @if(session('success'))
                        <div x-data="{ show: true }" 
                             x-show="show" 
                             x-transition 
                             class="flex items-start justify-between rounded-xl border border-emerald-200 bg-emerald-50/80 p-4 text-emerald-900 shadow-sm backdrop-blur">
                            <div class="flex items-start gap-3">
                                <div class="rounded-lg bg-emerald-100 p-1.5 text-emerald-600 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-emerald-800">Operasi Berhasil</h3>
                                    <p class="mt-0.5 text-xs text-emerald-700">{{ session('success') }}</p>
                                </div>
                            </div>
                            <button @click="show = false" type="button" class="text-emerald-500 hover:text-emerald-700 rounded-lg p-1 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    <!-- ERROR / STATUS ALERT -->
                    @if(session('error') || session('status'))
                        <div x-data="{ show: true }" 
                             x-show="show" 
                             x-transition 
                             class="flex items-start justify-between rounded-xl border border-rose-200 bg-rose-50/80 p-4 text-rose-900 shadow-sm backdrop-blur">
                            <div class="flex items-start gap-3">
                                <div class="rounded-lg bg-rose-100 p-1.5 text-rose-600 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-rose-800">Perhatian</h3>
                                    <p class="mt-0.5 text-xs text-rose-700">{{ session('error') ?? session('status') }}</p>
                                </div>
                            </div>
                            <button @click="show = false" type="button" class="text-rose-500 hover:text-rose-700 rounded-lg p-1 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    <!-- VALIDATION ERRORS LIST -->
                    @if($errors->any())
                        <div x-data="{ show: true }" 
                             x-show="show" 
                             x-transition 
                             class="rounded-xl border border-rose-200 bg-rose-50/90 p-4 shadow-sm backdrop-blur">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start gap-3">
                                    <div class="rounded-lg bg-rose-100 p-1.5 text-rose-600 mt-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-rose-800">
                                            Terdapat beberapa kendala input yang perlu diperbaiki:
                                        </h3>
                                        <ul class="mt-2 list-disc list-inside text-xs text-rose-700 space-y-1">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <button @click="show = false" type="button" class="text-rose-500 hover:text-rose-700 rounded-lg p-1 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif

                </div>

                <!-- =============================================================== -->
                <!-- CONTENT YIELD SLOT                                             -->
                <!-- =============================================================== -->
                @yield('content')
                {{ $slot ?? '' }}

            </main>

            <!-- Light & Modern Footer -->
            <footer class="mt-auto border-t border-slate-200 bg-white py-4 px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
                    <p>&copy; {{ date('Y') }} <strong>Katering Rasa Nusantara</strong>. All rights reserved.</p>
                    <p class="text-slate-400">Sistem Manajemen Pesanan & Logistik Katering Berbasis Jadwal</p>
                </div>
            </footer>

        </div>

    </div>

    @stack('scripts')
</body>
</html>
