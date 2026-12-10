@extends('layouts.app')

@section('title', 'Ajukan Barang Keluar')
@section('page-title', 'Pengajuan Barang Keluar (FEFO)')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm max-w-4xl"
     x-data="{
         rows: [{ item_id: '', qty: '' }],
         addRow() { this.rows.push({ item_id: '', qty: '' }); },
         removeRow(i) { if (this.rows.length > 1) this.rows.splice(i, 1); }
     }">
    <form method="POST" action="{{ route('stock-outs.store') }}" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="request_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Permintaan <span class="text-rose-500">*</span></label>
                <input type="date" id="request_date" name="request_date" value="{{ old('request_date', now()->toDateString()) }}" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <div>
                <label for="destination" class="block text-sm font-semibold text-slate-700 mb-1">Tujuan Penggunaan <span class="text-rose-500">*</span></label>
                <input type="text" id="destination" name="destination" value="{{ old('destination') }}" required placeholder="Contoh: Dapur Utama / Bar / Pastry"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-slate-800">Daftar Bahan Baku Diminta</h3>
                <button type="button" @click="addRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-semibold transition">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Baris</span>
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(row, index) in rows" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 items-end">
                        <div class="sm:col-span-8">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Bahan Baku (Tersedia) *</label>
                            <select :name="'items[' + index + '][item_id]'" x-model="row.item_id" required
                                    class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">-- Pilih Bahan Baku --</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->name }} (Stok: {{ number_format((float) $item->current_stock, 2) }} {{ $item->unit?->symbol }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah *</label>
                            <input type="number" step="0.01" min="0.01" :name="'items[' + index + '][qty]'" x-model="row.qty" required
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>

                        <div class="sm:col-span-1 flex justify-end">
                            <button type="button" @click="removeRow(index)" x-show="rows.length > 1"
                                    class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('stock-outs.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 text-white text-sm font-semibold rounded-xl hover:bg-amber-700 transition">
                <i data-lucide="send" class="w-4 h-4"></i>
                <span>Kirim Pengajuan</span>
            </button>
        </div>
    </form>
</div>
@endsection
