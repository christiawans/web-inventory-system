@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page-title', '15. Pengaturan Sistem & Backup')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Pengaturan -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i data-lucide="settings" class="w-4 h-4 text-emerald-600"></i>
            <span>Profil Organisasi &amp; Konfigurasi Aplikasi</span>
        </h2>

        <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="org_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Organisasi / Gudang <span class="text-rose-500">*</span></label>
                    <input type="text" id="org_name" name="org_name" value="{{ old('org_name', $setting->org_name) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="org_phone" class="block text-sm font-semibold text-slate-700 mb-1">Telepon</label>
                    <input type="text" id="org_phone" name="org_phone" value="{{ old('org_phone', $setting->org_phone) }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="org_email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" id="org_email" name="org_email" value="{{ old('org_email', $setting->org_email) }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div class="sm:col-span-2">
                    <label for="org_address" class="block text-sm font-semibold text-slate-700 mb-1">Alamat</label>
                    <textarea id="org_address" name="org_address" rows="2" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('org_address', $setting->org_address) }}</textarea>
                </div>

                <div>
                    <label for="expired_warning_days" class="block text-sm font-semibold text-slate-700 mb-1">Peringatan Kedaluwarsa (Hari) <span class="text-rose-500">*</span></label>
                    <input type="number" min="1" max="365" id="expired_warning_days" name="expired_warning_days" value="{{ old('expired_warning_days', $setting->expired_warning_days) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="session_timeout_minutes" class="block text-sm font-semibold text-slate-700 mb-1">Batas Sesi Idle (Menit) <span class="text-rose-500">*</span></label>
                    <input type="number" min="5" max="1440" id="session_timeout_minutes" name="session_timeout_minutes" value="{{ old('session_timeout_minutes', $setting->session_timeout_minutes) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="low_stock_alert_enabled" value="0">
                    <input type="checkbox" name="low_stock_alert_enabled" value="1" @checked(old('low_stock_alert_enabled', $setting->low_stock_alert_enabled))
                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-sm font-medium text-slate-700">Aktifkan Peringatan Otomatis Stok Minimum</span>
                </label>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Panel Backup Database -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4 h-fit">
        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
            <i data-lucide="database-backup" class="w-4 h-4 text-sky-600"></i>
            <span>Backup Basis Data</span>
        </h2>
        <p class="text-xs text-slate-500 leading-relaxed">
            Buat salinan cadangan seluruh tabel inventaris ke format JSON di <code class="bg-slate-100 px-1 rounded">storage/app/private/backups</code> dan unduh langsung.
        </p>

        <form method="POST" action="{{ route('settings.backup') }}">
            @csrf
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-sky-600 text-white text-sm font-semibold rounded-xl hover:bg-sky-700 transition">
                <i data-lucide="download-cloud" class="w-4 h-4"></i>
                <span>Buat &amp; Unduh Backup</span>
            </button>
        </form>

        @if($backups->isNotEmpty())
            <div class="pt-3 border-t border-slate-100">
                <div class="text-xs font-bold text-slate-700 mb-2">Riwayat Backup Tersimpan:</div>
                <ul class="space-y-1.5 text-xs text-slate-600">
                    @foreach($backups->take(5) as $b)
                        <li class="flex items-center justify-between bg-slate-50 px-2.5 py-1.5 rounded-lg">
                            <span class="truncate font-mono text-[11px]">{{ $b['name'] }}</span>
                            <span class="text-slate-400 shrink-0 ml-2">{{ number_format($b['size'] / 1024, 1) }} KB</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection
