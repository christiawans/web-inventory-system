@extends('layouts.app')

@section('title', 'Master Data Bahan Baku')
@section('page-title', '04. Master Data Bahan Baku')

@section('content')
@php $canWrite = auth()->user()->hasRole('admin', 'petugas_gudang'); @endphp
<div class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
        <form method="GET" action="{{ route('items.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative w-full sm:w-56">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari SKU atau nama bahan..."
                       class="pl-9 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <select name="category_id" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="location_id" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Lokasi</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->warehouse_name }} — {{ $loc->rack_code }}</option>
                @endforeach
            </select>

            <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Status</option>
                <option value="1" @selected(request('status') === '1')>Aktif</option>
                <option value="0" @selected(request('status') === '0')>Nonaktif</option>
            </select>

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['search', 'category_id', 'location_id', 'status']))
                <a href="{{ route('items.index') }}" class="inline-flex items-center gap-1 px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        @if($canWrite)
            <a href="{{ route('items.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition shadow-xs shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Bahan Baku</span>
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">SKU &amp; Nama Bahan</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Lokasi Default</th>
                        <th class="px-4 py-3 text-right font-semibold">Stok Saat Ini</th>
                        <th class="px-4 py-3 text-right font-semibold">Stok Min</th>
                        <th class="px-4 py-3 text-center font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('items.show', $item) }}" class="font-semibold text-slate-800 hover:text-emerald-700">
                                    {{ $item->name }}
                                </a>
                                <div class="text-xs text-slate-500 font-mono">{{ $item->sku }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                @if($item->defaultLocation)
                                    <span>{{ $item->defaultLocation->warehouse_name }}</span>
                                    <span class="text-xs text-slate-400">({{ $item->defaultLocation->rack_code }})</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-bold {{ $item->isLowStock() ? 'text-amber-600' : 'text-slate-800' }}">
                                {{ number_format((float) $item->current_stock, 2) }} {{ $item->unit?->symbol }}
                            </td>
                            <td class="px-4 py-3 text-right text-slate-500">
                                {{ number_format((float) $item->min_stock, 2) }} {{ $item->unit?->symbol }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('items.show', $item) }}" class="inline-flex items-center gap-1 text-sky-600 hover:text-sky-800 font-semibold">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        <span>Detail</span>
                                    </a>
                                    @if($canWrite)
                                        <a href="{{ route('items.edit', $item) }}" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 font-semibold">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Ubah</span>
                                        </a>
                                        <form method="POST" action="{{ route('items.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus atau nonaktifkan bahan baku {{ $item->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:text-rose-800 font-semibold">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                <div>Tidak ada bahan baku ditemukan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $items->links() }}</div>
        @endif
    </div>
</div>
@endsection
