@extends('layouts.app')

@section('title', 'Detail Bahan Baku')
@section('page-title', 'Detail Bahan Baku')

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-6">
    <div class="flex items-start justify-between border-b border-slate-100 pb-4">
        <div>
            <div class="text-xs font-mono text-slate-500">{{ $item->sku }}</div>
            <h2 class="text-xl font-bold text-slate-800 mt-0.5">{{ $item->name }}</h2>
        </div>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
        </span>
    </div>

    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
        <div>
            <dt class="text-slate-500">Kategori</dt>
            <dd class="font-medium text-slate-800 mt-0.5">
                {{ $item->category?->parent ? $item->category->parent->name . ' → ' : '' }}{{ $item->category?->name ?? '-' }}
            </dd>
        </div>
        <div>
            <dt class="text-slate-500">Satuan</dt>
            <dd class="font-medium text-slate-800 mt-0.5">{{ $item->unit?->name }} ({{ $item->unit?->symbol }})</dd>
        </div>
        <div>
            <dt class="text-slate-500">Lokasi Default</dt>
            <dd class="font-medium text-slate-800 mt-0.5">
                {{ $item->defaultLocation ? $item->defaultLocation->warehouse_name . ' — ' . $item->defaultLocation->rack_code : '-' }}
            </dd>
        </div>
        <div>
            <dt class="text-slate-500">Masa Simpan</dt>
            <dd class="font-medium text-slate-800 mt-0.5">{{ $item->shelf_life_days ? $item->shelf_life_days . ' hari' : '-' }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Stok Saat Ini</dt>
            <dd class="font-bold text-lg text-slate-800 mt-0.5">{{ number_format((float) $item->current_stock, 2) }} {{ $item->unit?->symbol }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Batas Stok Minimum</dt>
            <dd class="font-medium text-slate-800 mt-0.5">{{ number_format((float) $item->min_stock, 2) }} {{ $item->unit?->symbol }}</dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-slate-500">Keterangan</dt>
            <dd class="text-slate-700 mt-0.5">{{ $item->description ?: '-' }}</dd>
        </div>
    </dl>

    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="{{ route('items.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Kembali</a>
        @if(auth()->user()->hasRole('admin', 'petugas_gudang'))
            <a href="{{ route('items.edit', $item) }}" class="px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition">
                Ubah Bahan Baku
            </a>
        @endif
    </div>
</div>
@endsection
