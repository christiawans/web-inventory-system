<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Sistem Inventaris F&B') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F6F8F7] text-slate-800" x-data="{ sidebarOpen: false }">
@php
    $user = auth()->user();
    $unreadNotifications = \App\Models\Notification::query()
        ->where('is_read', false)
        ->where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('role_target', $user->role)
              ->orWhere(function ($q2) {
                  $q2->whereNull('user_id')->whereNull('role_target');
              });
        })
        ->count();
@endphp

<div class="min-h-screen flex">
    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-xs lg:hidden" style="display: none;"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-40 w-68 bg-slate-900 text-slate-200 flex flex-col transition-transform duration-200 ease-in-out lg:static lg:w-64 lg:shrink-0 border-r border-slate-800">
        <!-- Brand -->
        <div class="h-16 px-4 flex items-center justify-between border-b border-slate-800/90 shrink-0 bg-slate-950/30">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white flex items-center justify-center shadow-md shadow-emerald-900/40">
                    <i data-lucide="chef-hat" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="text-sm font-bold text-white leading-tight tracking-tight">Inventaris F&amp;B</div>
                    <div class="text-[11px] text-emerald-400 font-semibold">Gudang Bahan Baku</div>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Grouped Navigation (16 Modules) -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-[13px]">
            <!-- 1. Utama -->
            <div>
                <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">Utama</div>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white font-semibold shadow-sm shadow-emerald-900/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                    <span>02. Dashboard</span>
                </a>
            </div>

            <!-- 2. Master Data -->
            <div>
                <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">Master Data</div>
                <div class="space-y-1">
                    <a href="{{ route('items.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('items.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="package" class="w-4 h-4 shrink-0"></i>
                        <span>04. Bahan Baku</span>
                    </a>
                    <a href="{{ route('categories.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('categories.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="tags" class="w-4 h-4 shrink-0"></i>
                        <span>05. Kategori</span>
                    </a>
                    <a href="{{ route('units.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('units.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="scale" class="w-4 h-4 shrink-0"></i>
                        <span>06. Satuan</span>
                    </a>
                    <a href="{{ route('suppliers.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('suppliers.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="truck" class="w-4 h-4 shrink-0"></i>
                        <span>07. Data Supplier</span>
                    </a>
                    <a href="{{ route('locations.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('locations.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="warehouse" class="w-4 h-4 shrink-0"></i>
                        <span>08. Lokasi / Gudang</span>
                    </a>
                </div>
            </div>

            <!-- 3. Transaksi -->
            <div>
                <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">Transaksi</div>
                <div class="space-y-1">
                    <a href="{{ route('stock-ins.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('stock-ins.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="arrow-down-to-line" class="w-4 h-4 shrink-0"></i>
                        <span>09. Barang Masuk</span>
                    </a>
                    <a href="{{ route('stock-outs.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('stock-outs.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="arrow-up-from-line" class="w-4 h-4 shrink-0"></i>
                        <span>10. Barang Keluar</span>
                    </a>
                </div>
            </div>

            <!-- 4. Stok & Laporan -->
            <div>
                <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">Stok &amp; Laporan</div>
                <div class="space-y-1">
                    <a href="{{ route('stock-movements.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('stock-movements.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="arrow-left-right" class="w-4 h-4 shrink-0"></i>
                        <span>11. Manajemen Stok</span>
                    </a>
                    <a href="{{ route('stock-opnames.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('stock-opnames.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="clipboard-check" class="w-4 h-4 shrink-0"></i>
                        <span>12. Stock Opname</span>
                    </a>
                    <a href="{{ route('reports.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('reports.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0"></i>
                        <span>13. Laporan</span>
                    </a>
                    <a href="{{ route('notifications.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('notifications.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <i data-lucide="bell" class="w-4 h-4 shrink-0"></i>
                            <span class="truncate">14. Notifikasi</span>
                        </span>
                        @if($unreadNotifications > 0)
                            <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-amber-500 text-white font-bold">{{ $unreadNotifications }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- 5. Administrasi -->
            <div>
                <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">Administrasi</div>
                <div class="space-y-1">
                    @if($user->isAdmin())
                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('users.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                            <span>03. Manajemen User</span>
                        </a>
                        <a href="{{ route('settings.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('settings.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
                            <span>15. Pengaturan</span>
                        </a>
                        <a href="{{ route('audit-logs.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('audit-logs.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i data-lucide="history" class="w-4 h-4 shrink-0"></i>
                            <span>16. Audit Log</span>
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-emerald-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="user-cog" class="w-4 h-4 shrink-0"></i>
                        <span>01. Profil &amp; Sesi</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-3.5 border-t border-slate-800 bg-slate-950/30 text-xs text-slate-400">
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Sesi: <strong class="text-emerald-300">{{ $user->roleLabel() }}</strong></span>
                </span>
                <span class="text-[11px] text-slate-500">v1.0</span>
            </div>
        </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-16 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-500 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">
                        @yield('page-title', $header ?? 'Dashboard')
                    </h1>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <!-- Notification Badge -->
                <a href="{{ route('notifications.index') }}"
                   class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition"
                   title="Notifikasi">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    @if($unreadNotifications > 0)
                        <span class="absolute top-1 right-1 px-1.5 py-0.2 text-[10px] font-bold bg-amber-500 text-white rounded-full">
                            {{ $unreadNotifications }}
                        </span>
                    @endif
                </a>

                <!-- User Info & Role Badge -->
                <a href="{{ route('profile.edit') }}"
                   class="hidden sm:flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 hover:border-emerald-300 transition">
                    <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="leading-tight">
                        <div class="text-xs font-bold text-slate-800">{{ $user->name }}</div>
                        <div class="text-[10px] font-semibold text-emerald-700">{{ $user->roleLabel() }}</div>
                    </div>
                </a>

                <!-- Direct Logout Button -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 transition"
                            title="Keluar dari sistem">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center gap-3 shadow-xs">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 flex items-center gap-3 shadow-xs">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-5 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800 flex items-center gap-3 shadow-xs">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 shrink-0"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 shadow-xs">
                    <div class="font-semibold mb-1 flex items-center gap-2">
                        <i data-lucide="x-circle" class="w-4 h-4 text-rose-600"></i>
                        <span>Terdapat kesalahan pada input:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @hasSection('content')
                @yield('content')
            @else
                {{ $slot ?? '' }}
            @endif
        </main>
    </div>
</div>
</body>
</html>
