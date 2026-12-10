@extends('layouts.app')

@section('title', 'Manajemen Stok & Kartu Stok')
@section('page-title', '11. Manajemen Stok & Mutasi')

@section('content')
@php $canWrite = auth()->user()->hasRole('admin', 'petugas_gudang'); @endphp
<div class="space-y-6">
    <!-- Filter & Action -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
        <form method="GET" action="{{ route('stock-movements.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative w-full sm:w-52">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari SKU / nama..."
                       class="pl-9 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <select name="stock_status" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Status Stok</option>
                <option value="safe" @selected(request('stock_status') === 'safe')>Aman</option>
                <option value="low" @selected(request('stock_status') === 'low')>Menipis</option>
                <option value="empty" @selected(request('stock_status') === 'empty')>Habis</option>
            </select>

            <select name="item_id" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Bahan Baku (Kartu Stok)</option>
                @foreach($allItems as $it)
                    <option value="{{ $it->id }}" @selected(request('item_id') == $it->id)>{{ $it->name }}</option>
                @endforeach
            </select>

            <select name="movement_type" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Tipe Mutasi</option>
                <option value="in" @selected(request('movement_type') === 'in')>Masuk</option>
                <option value="out" @selected(request('movement_type') === 'out')>Keluar</option>
                <option value="transfer" @selected(request('movement_type') === 'transfer')>Transfer</option>
                <option value="opname_adjustment" @selected(request('movement_type') === 'opname_adjustment')>Penyesuaian Opname</option>
            </select>

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
        </form>

        @if($canWrite)
            <a href="{{ route('stock-movements.transfer') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-sky-600 text-white text-sm font-semibold rounded-xl hover:bg-sky-700 transition shrink-0">
                <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
                <span>Mutasi Antar Lokasi</span>
            </a>
        @endif
    </div>

    <!-- Ringkasan Stok Terkini -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 font-bold text-slate-800 text-sm flex items-center gap-2">
            <i data-lucide="boxes" class="w-4 h-4 text-emerald-600"></i>
            <span>Stok Terkini Per Bahan Baku</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">SKU &amp; Nama</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-right font-semibold">Stok Saat Ini</th>
                        <th class="px-4 py-3 text-right font-semibold">Min. Stok</th>
                        <th class="px-4 py-3 text-center font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $item->name }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $item->sku }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900">{{ number_format((float) $item->current_stock, 2) }} {{ $item->unit?->symbol }}</td>
                            <td class="px-4 py-3 text-right text-slate-500">{{ number_format((float) $item->min_stock, 2) }} {{ $item->unit?->symbol }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($item->current_stock <= 0)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Habis</span>
                                @elseif($item->isLowStock())
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menipis</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada data bahan baku.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $items->links() }}</div>
        @endif
    </div>

    <!-- Detail Batch Aktif -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 font-bold text-slate-800 text-sm flex items-center gap-2">
            <i data-lucide="layers" class="w-4 h-4 text-sky-600"></i>
            <span>Batch Aktif &amp; Tanggal Kedaluwarsa (Urutan FEFO)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                        <th class="px-4 py-3 text-left font-semibold">No. Batch</th>
                        <th class="px-4 py-3 text-left font-semibold">Lokasi / Rak</th>
                        <th class="px-4 py-3 text-left font-semibold">Kedaluwarsa</th>
                        <th class="px-4 py-3 text-right font-semibold">Sisa Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($batches as $batch)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $batch->item?->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $batch->batch_code }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $batch->location?->code }} ({{ $batch->location?->warehouse_name }})</td>
                            <td class="px-4 py-3">
                                @if($batch->expired_date)
                                    <span class="{{ $batch->expired_date->isPast() ? 'text-rose-600 font-bold' : ($batch->expired_date->lte(now()->addDays(7)) ? 'text-amber-600 font-semibold' : 'text-slate-600') }}">
                                        {{ $batch->expired_date->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-800">{{ number_format((float) $batch->remaining_qty, 2) }} {{ $batch->item?->unit?->symbol }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada batch aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($batches->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $batches->links() }}</div>
        @endif
    </div>

    <!-- Riwayat Kartu Stok -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 font-bold text-slate-800 text-sm flex items-center gap-2">
            <i data-lucide="file-clock" class="w-4 h-4 text-amber-600"></i>
            <span>Kartu Stok (Riwayat Mutasi)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Waktu &amp; Pelaku</th>
                        <th class="px-4 py-3 text-left font-semibold">Referensi</th>
                        <th class="px-4 py-3 text-left font-semibold">Tipe</th>
                        <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                        <th class="px-4 py-3 text-right font-semibold">Sebelum</th>
                        <th class="px-4 py-3 text-right font-semibold">Perubahan</th>
                        <th class="px-4 py-3 text-right font-semibold">Sesudah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movements as $move)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 text-xs text-slate-500">
                                <div class="font-medium text-slate-700">{{ $move->created_at?->format('d/m/Y H:i') }}</div>
                                <div>{{ $move->creator?->name ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $move->reference_code }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                    {{ $move->movement_type === 'in' ? 'bg-emerald-100 text-emerald-800' : ($move->movement_type === 'out' ? 'bg-amber-100 text-amber-800' : ($move->movement_type === 'transfer' ? 'bg-sky-100 text-sky-800' : 'bg-indigo-100 text-indigo-800')) }}">
                                    {{ strtoupper($move->movement_type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800">{{ $move->item?->name }}</div>
                                <div class="text-xs text-slate-500">{{ $move->notes }}</div>
                            </td>
                            <td class="px-4 py-3 text-right text-slate-600">{{ number_format((float) $move->qty_before, 2) }}</td>
                            <td class="px-4 py-3 text-right font-bold {{ $move->qty_change >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $move->qty_change >= 0 ? '+' : '' }}{{ number_format((float) $move->qty_change, 2) }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-800">{{ number_format((float) $move->qty_after, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat mutasi stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movements->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $movements->links() }}</div>
        @endif
    </div>
</div>
@endsection
