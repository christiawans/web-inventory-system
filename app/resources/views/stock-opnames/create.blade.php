@extends('layouts.app')

@section('title', 'Buat Sesi Stock Opname')
@section('page-title', 'Buat Sesi Stock Opname Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="{{ route('stock-opnames.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="location_id" class="block text-sm font-semibold text-slate-700 mb-1">Lokasi / Rak Opname <span class="text-rose-500">*</span></label>
            <select id="location_id" name="location_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">-- Pilih Lokasi / Rak --</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->code }} — {{ $loc->warehouse_name }} ({{ $loc->rack_code }})</option>
                @endforeach
            </select>
            <p class="text-xs text-slate-500 mt-1">Sistem akan membekukan (snapshot) stok sistem pada lokasi terpilih sebagai acuan hitung fisik.</p>
        </div>

        <div>
            <label for="opname_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Opname <span class="text-rose-500">*</span></label>
            <input type="date" id="opname_date" name="opname_date" value="{{ old('opname_date', now()->toDateString()) }}" required
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
        </div>

        <div>
            <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1">Catatan</label>
            <textarea id="notes" name="notes" rows="2" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('notes') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('stock-opnames.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                <i data-lucide="camera" class="w-4 h-4"></i>
                <span>Snapshot &amp; Mulai Opname</span>
            </button>
        </div>
    </form>
</div>
@endsection
