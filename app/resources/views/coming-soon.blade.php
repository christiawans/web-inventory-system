@extends('layouts.app')

@section('title', 'Modul Dalam Pengembangan')
@section('page-title', 'Modul Tahap Berikutnya')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/90 p-8 text-center max-w-xl mx-auto mt-8 shadow-sm">
    <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center mb-4">
        <i data-lucide="clock-3" class="w-7 h-7"></i>
    </div>
    <h2 class="text-lg font-bold text-slate-900">Modul "{{ ucwords(str_replace('-', ' ', $module)) }}" Disiapkan untuk Tahap Berikutnya</h2>
    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
        Skema database MySQL dan model Eloquent untuk modul ini sudah tersedia. Fitur transaksi dan laporan akan diaktifkan pada Tahap 2 &amp; Tahap 3.
    </p>
    <div class="mt-6">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>
</div>
@endsection
