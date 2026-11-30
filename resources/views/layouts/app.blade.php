<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'JekCargo') }} - Platform Visibilitas Global</title>

    <!-- Google Fonts & Tailwind CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        jek: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet Map CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .gradient-brand {
            background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #0d9488 100%);
        }
        .gradient-card {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }
        .gradient-header {
            background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased flex flex-col min-h-screen">

    <!-- Bilah Navigasi Atas -->
    <header class="sticky top-0 z-40 bg-white border-b border-emerald-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl gradient-brand flex items-center justify-center text-white shadow-md shadow-emerald-900/20 group-hover:scale-105 transition">
                            <i class="fa-solid fa-anchor text-lg"></i>
                        </div>
                        <div>
                            <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-emerald-800 to-teal-700 bg-clip-text text-transparent">JekCargo</span>
                            <span class="hidden sm:inline-block text-[10px] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 ml-1.5">Visibilitas</span>
                        </div>
                    </a>

                    <!-- Tautan Navigasi -->
                    <nav class="hidden md:flex items-center gap-1">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/50' }}">
                                <i class="fa-solid fa-chart-pie mr-1.5 text-xs text-emerald-600"></i>Dasbor
                            </a>
                            <a href="{{ route('shipments.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('shipments.*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/50' }}">
                                <i class="fa-solid fa-box mr-1.5 text-xs text-emerald-600"></i>Pengiriman
                            </a>
                            <a href="{{ route('exceptions.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('exceptions.*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/50' }}">
                                <i class="fa-solid fa-triangle-exclamation mr-1.5 text-xs text-amber-500"></i>Insiden
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('carriers.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('carriers.*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/50' }}">
                                    <i class="fa-solid fa-ship mr-1.5 text-xs text-emerald-600"></i>Operator
                                </a>
                                <a href="{{ route('locations.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('locations.*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/50' }}">
                                    <i class="fa-solid fa-location-dot mr-1.5 text-xs text-emerald-600"></i>Lokasi
                                </a>
                                <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('audit-logs.*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/50' }}">
                                    <i class="fa-solid fa-shield-halved mr-1.5 text-xs text-emerald-600"></i>Audit
                                </a>
                                <a href="{{ route('settings.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('settings.*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/50' }}">
                                    <i class="fa-solid fa-sliders mr-1.5 text-xs text-emerald-600"></i>Pengaturan
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>

                <!-- Aksi Sisi Kanan -->
                <div class="flex items-center gap-3">
                    <!-- Input Lacak Publik Cepat -->
                    <form action="{{ route('public.track') }}" method="GET" class="hidden lg:flex items-center relative">
                        <input type="text" name="number" placeholder="Lacak pengiriman #..." class="pl-9 pr-3 py-1.5 text-xs rounded-lg border border-emerald-200 bg-emerald-50/30 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white w-48 transition">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 text-xs text-emerald-600"></i>
                    </form>

                    @auth
                        <!-- Dropdown Notifikasi -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="relative p-2 text-slate-500 hover:text-emerald-700 rounded-lg hover:bg-emerald-50 transition">
                                <i class="fa-regular fa-bell text-lg"></i>
                                @php
                                    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                                @endphp
                                @if($unreadCount > 0)
                                    <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-80 rounded-xl bg-white shadow-xl border border-slate-100 py-2 z-50">
                                <div class="px-4 py-2 border-b border-slate-100 flex items-center justify-between">
                                    <span class="font-bold text-xs uppercase tracking-wider text-slate-600">Notifikasi ({{ $unreadCount }} baru)</span>
                                    <a href="{{ route('notifications.index') }}" class="text-xs text-emerald-700 hover:underline">Lihat semua</a>
                                </div>
                                <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
                                    @forelse(auth()->user()->notifications()->latest()->take(4)->get() as $notif)
                                        <div class="p-3 text-xs {{ $notif->is_read ? 'opacity-70 bg-white' : 'bg-emerald-50/40' }}">
                                            <p class="font-bold text-slate-800">{{ $notif->title }}</p>
                                            <p class="text-slate-500 mt-0.5 line-clamp-2">{{ $notif->message }}</p>
                                            <span class="text-[10px] text-slate-400 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                                        </div>
                                    @empty
                                        <div class="p-4 text-center text-xs text-slate-400">Belum ada notifikasi.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Profil Pengguna -->
                        <div class="flex items-center gap-3 pl-2 border-l border-slate-200">
                            <div class="text-right hidden sm:block">
                                <div class="text-xs font-bold text-slate-800">{{ auth()->user()->name }}</div>
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-emerald-600">{{ auth()->user()->role }}</div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" title="Keluar" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition">
                                    <i class="fa-solid fa-right-from-bracket text-base"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-emerald-800 hover:text-emerald-950 px-3 py-1.5 rounded-lg transition">Masuk</a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold text-white px-4 py-2 rounded-xl gradient-brand shadow-sm hover:shadow-md transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Pesan Flash -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 mb-4 flex items-center justify-between text-emerald-800 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-600 hover:text-emerald-900"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 mb-4 flex items-center justify-between text-amber-900 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('warning') }}</span>
                </div>
                <button @click="show = false" class="text-amber-600 hover:text-amber-900"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 mb-4 text-rose-800 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex items-start justify-between">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-xmark text-rose-600 text-lg mt-0.5"></i>
                        <div>
                            <span class="text-sm font-semibold block">{{ session('error') ?? 'Mohon periksa kesalahan berikut:' }}</span>
                            @if($errors->any())
                                <ul class="list-disc list-inside text-xs mt-1 space-y-0.5 text-rose-700">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                    <button @click="show = false" class="text-rose-600 hover:text-rose-900"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        @endif
    </div>

    <!-- Area Konten Utama -->
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-8 mt-12 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md gradient-brand flex items-center justify-center text-white text-[10px]">
                    <i class="fa-solid fa-anchor"></i>
                </div>
                <span class="font-bold text-slate-700">JekCargo Platform Visibilitas & Pelacakan</span>
                <span class="text-slate-400">| Proyek Akhir Pemrograman Web 2</span>
            </div>
            <div class="text-slate-400">
                Leaflet.js + OpenStreetMap &bull; Open-Meteo Weather API &bull; Laravel REST API
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
