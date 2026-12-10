<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistem Inventaris F&B') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-[#F6F8F7] min-h-screen">
        <div class="min-h-screen flex flex-col lg:flex-row">
            <!-- Left Visual Brand Panel -->
            <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 text-white p-10 xl:p-14 flex-col justify-between relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-emerald-500/20 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-amber-500/15 blur-3xl"></div>

                <div class="relative z-10 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/25 border border-emerald-400/40 backdrop-blur flex items-center justify-center shadow-lg">
                        <i data-lucide="chef-hat" class="w-6 h-6 text-emerald-200"></i>
                    </div>
                    <div>
                        <div class="text-lg font-bold tracking-tight">Sistem Inventaris</div>
                        <div class="text-xs font-semibold text-emerald-300 uppercase tracking-widest">Gudang Bahan Baku F&amp;B</div>
                    </div>
                </div>

                <div class="relative z-10 space-y-6 my-auto py-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-medium text-emerald-100">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-300"></i>
                        <span>Kontrol Stok, Batch &amp; Cold-Chain F&amp;B</span>
                    </div>

                    <h2 class="text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight">
                        Kelola Bahan Baku Dapur &amp; Gudang Secara Akurat.
                    </h2>
                    <p class="text-emerald-100/85 text-sm xl:text-base leading-relaxed max-w-md">
                        Pantau bahan kering, chiller, dan freezer, kelola supplier berizin edar, serta jaga transparansi stok dengan jejak audit lengkap.
                    </p>

                    <div class="grid grid-cols-3 gap-3 pt-2 max-w-md">
                        <div class="rounded-xl bg-white/10 border border-white/15 p-3 backdrop-blur-sm">
                            <i data-lucide="thermometer-snowflake" class="w-5 h-5 text-sky-300 mb-1.5"></i>
                            <div class="text-xs font-semibold">Zona Suhu</div>
                            <div class="text-[11px] text-emerald-200/80">Dry, Chiller, Freezer</div>
                        </div>
                        <div class="rounded-xl bg-white/10 border border-white/15 p-3 backdrop-blur-sm">
                            <i data-lucide="package-check" class="w-5 h-5 text-emerald-300 mb-1.5"></i>
                            <div class="text-xs font-semibold">FEFO Ready</div>
                            <div class="text-[11px] text-emerald-200/80">Kontrol Kedaluwarsa</div>
                        </div>
                        <div class="rounded-xl bg-white/10 border border-white/15 p-3 backdrop-blur-sm">
                            <i data-lucide="clipboard-list" class="w-5 h-5 text-amber-300 mb-1.5"></i>
                            <div class="text-xs font-semibold">Audit Trail</div>
                            <div class="text-[11px] text-emerald-200/80">16 Modul Terintegrasi</div>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 text-xs text-emerald-200/75 flex items-center justify-between">
                    <span>&copy; {{ date('Y') }} Gudang Bahan Baku F&amp;B</span>
                    <span>Laravel + MySQL</span>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-10">
                <div class="lg:hidden flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-md shadow-emerald-600/25">
                        <i data-lucide="chef-hat" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="text-base font-bold text-slate-900">Sistem Inventaris</div>
                        <div class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider">Gudang Bahan Baku F&amp;B</div>
                    </div>
                </div>

                <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200/90 p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
