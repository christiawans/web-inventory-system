@extends('layouts.app')

@section('title', 'Mutasi Antar Lokasi')
@section('page-title', 'Mutasi Stok Antar Lokasi / Rak')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="{{ route('stock-movements.transfer.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="batch_id" class="block text-sm font-semibold text-slate-700 mb-1">Pilih Batch &amp; Lokasi Asal <span class="text-rose-500">*</span></label>
            <select id="batch_id" name="batch_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">-- Pilih Batch Aktif --</option>
                @foreach($batches as $batch)
                    <option value="{{ $batch->id }}" @selected(old('batch_id') == $batch->id)>
                        {{ $batch->item?->name }} | Batch: {{ $batch->batch_code }} | Asal: {{ $batch->location?->code }} | Sisa: {{ number_format((float) $batch->remaining_qty, 2) }} {{ $batch->item?->unit?->symbol }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="to_location_id" class="block text-sm font-semibold text-slate-700 mb-1">Lokasi / Rak Tujuan <span class="text-rose-500">*</span></label>
            <select id="to_location_id" name="to_location_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">-- Pilih Lokasi Tujuan --</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}" @selected(old('to_location_id') == $loc->id)>
                        {{ $loc->code }} — {{ $loc->warehouse_name }} ({{ strtoupper($loc->zone_type) }} • Sisa kapasitas: {{ number_format((float) ($loc->capacity - $loc->current_usage), 2) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="qty" class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Mutasi <span class="text-rose-500">*</span></label>
            <input type="number" step="0.01" min="0.01" id="qty" name="qty" value="{{ old('qty') }}" required
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
        </div>

        <div>
            <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1">Catatan Mutasi</label>
            <textarea id="notes" name="notes" rows="2" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('notes') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('stock-movements.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-sky-600 text-white text-sm font-semibold rounded-xl hover:bg-sky-700 transition">
                <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
                <span>Proses Mutasi</span>
            </button>
        </div>
    </form>
</div>
@endsection
