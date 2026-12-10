@extends('layouts.app')

@section('title', 'Catat Barang Masuk')
@section('page-title', 'Catat Transaksi Barang Masuk')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm"
     x-data="{
         rows: [{ item_id: '', location_id: '', batch_code: '', expired_date: '', qty: '', unit_price: 0 }],
         addRow() { this.rows.push({ item_id: '', location_id: '', batch_code: '', expired_date: '', qty: '', unit_price: 0 }); },
         removeRow(i) { if (this.rows.length > 1) this.rows.splice(i, 1); }
     }">
    <form method="POST" action="{{ route('stock-ins.store') }}" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="transaction_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Penerimaan <span class="text-rose-500">*</span></label>
                <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <div>
                <label for="supplier_id" class="block text-sm font-semibold text-slate-700 mb-1">Supplier <span class="text-rose-500">*</span></label>
                <select id="supplier_id" name="supplier_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="">-- Pilih Supplier Aktif --</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" @selected(old('supplier_id') == $sup->id)>{{ $sup->name }} ({{ $sup->code }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1">Catatan Penerimaan</label>
                <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Nomor surat jalan / kondisi mutu"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-slate-800">Daftar Bahan Baku Diterima</h3>
                <button type="button" @click="addRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-semibold transition">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Baris</span>
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(row, index) in rows" :key="index">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 items-end">
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Bahan Baku *</label>
                            <select :name="'items[' + index + '][item_id]'" x-model="row.item_id" required
                                    class="w-full rounded-lg border-slate-300 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">-- Pilih Bahan --</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->unit?->symbol }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Lokasi / Rak *</label>
                            <select :name="'items[' + index + '][location_id]'" x-model="row.location_id" required
                                    class="w-full rounded-lg border-slate-300 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">-- Pilih Rak --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->code }} ({{ $loc->warehouse_name }} • Sisa: {{ number_format((float) ($loc->capacity - $loc->current_usage), 0) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">No. Batch *</label>
                            <input type="text" :name="'items[' + index + '][batch_code]'" x-model="row.batch_code" required placeholder="B-2026-01"
                                   class="w-full rounded-lg border-slate-300 text-xs uppercase font-mono focus:border-emerald-600 focus:ring-emerald-600">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Tgl Kedaluwarsa</label>
                            <input type="date" :name="'items[' + index + '][expired_date]'" x-model="row.expired_date"
                                   class="w-full rounded-lg border-slate-300 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                        </div>

                        <div class="md:col-span-1">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Qty *</label>
                            <input type="number" step="0.01" min="0.01" :name="'items[' + index + '][qty]'" x-model="row.qty" required
                                   class="w-full rounded-lg border-slate-300 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                        </div>

                        <div class="md:col-span-1 flex items-center justify-end gap-1">
                            <input type="hidden" :name="'items[' + index + '][unit_price]'" x-model="row.unit_price">
                            <button type="button" @click="removeRow(index)" x-show="rows.length > 1"
                                    class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 transition" title="Hapus baris">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('stock-ins.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Simpan Barang Masuk</span>
            </button>
        </div>
    </form>
</div>
@endsection
