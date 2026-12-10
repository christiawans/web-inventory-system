@extends('layouts.app')

@section('title', 'Laporan Inventaris')
@section('page-title', '13. Laporan Inventaris & Gudang')

@section('content')
<div class="space-y-4">
    <!-- Filter & Export Bar -->
    <div class="print:hidden bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm space-y-3">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Laporan</label>
                <select name="type" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="stock" @selected($type === 'stock')>Stok Bahan Baku</option>
                    <option value="movements" @selected($type === 'movements')>Mutasi / Kartu Stok</option>
                    <option value="expiring" @selected($type === 'expiring')>Batch Mendekati Kedaluwarsa</option>
                    <option value="stock_in" @selected($type === 'stock_in')>Transaksi Barang Masuk</option>
                    <option value="stock_out" @selected($type === 'stock_out')>Transaksi Barang Keluar</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Lokasi</label>
                <select name="location_id" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="">Semua Lokasi</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" @selected($locationId == $loc->id)>{{ $loc->code }} — {{ $loc->warehouse_name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <select name="category_id" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($categoryId == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-800 text-white text-sm font-semibold rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="search" class="w-4 h-4"></i>
                <span>Tampilkan</span>
            </button>

            <a href="{{ route('reports.export', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Ekspor CSV / Excel</span>
            </a>

            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-sky-600 text-white text-sm font-semibold rounded-xl hover:bg-sky-700 transition">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak</span>
            </button>
        </form>
    </div>

    <!-- Preview Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-800 text-base">
                    Pratinjau Laporan:
                    {{ match($type) {
                        'movements' => 'Mutasi / Kartu Stok',
                        'expiring' => "Batch Mendekati Kedaluwarsa (≤ {$warningDays} hari)",
                        'stock_in' => 'Transaksi Barang Masuk',
                        'stock_out' => 'Transaksi Barang Keluar',
                        default => 'Stok Bahan Baku Terkini'
                    } }}
                </h2>
                <p class="text-xs text-slate-500">Total baris: {{ $rows->count() }} • Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                @if($type === 'stock')
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">SKU</th>
                            <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                            <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                            <th class="px-4 py-3 text-left font-semibold">Lokasi</th>
                            <th class="px-4 py-3 text-right font-semibold">Stok Saat Ini</th>
                            <th class="px-4 py-3 text-right font-semibold">Stok Min</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($rows as $row)
                            <tr>
                                <td class="px-4 py-2.5 font-mono text-xs">{{ $row->sku }}</td>
                                <td class="px-4 py-2.5 font-medium">{{ $row->name }}</td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $row->category?->name ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $row->defaultLocation?->code ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-right font-bold">{{ number_format((float) $row->current_stock, 2) }} {{ $row->unit?->symbol }}</td>
                                <td class="px-4 py-2.5 text-right text-slate-500">{{ number_format((float) $row->min_stock, 2) }} {{ $row->unit?->symbol }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada data laporan untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                @elseif($type === 'movements')
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Waktu</th>
                            <th class="px-4 py-3 text-left font-semibold">Referensi</th>
                            <th class="px-4 py-3 text-left font-semibold">Tipe</th>
                            <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                            <th class="px-4 py-3 text-right font-semibold">Sebelum</th>
                            <th class="px-4 py-3 text-right font-semibold">Perubahan</th>
                            <th class="px-4 py-3 text-right font-semibold">Sesudah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($rows as $row)
                            <tr>
                                <td class="px-4 py-2.5 text-xs">{{ $row->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2.5 font-mono text-xs">{{ $row->reference_code }}</td>
                                <td class="px-4 py-2.5 uppercase text-xs font-semibold">{{ $row->movement_type }}</td>
                                <td class="px-4 py-2.5 font-medium">{{ $row->item?->name }}</td>
                                <td class="px-4 py-2.5 text-right">{{ number_format((float) $row->qty_before, 2) }}</td>
                                <td class="px-4 py-2.5 text-right font-bold {{ $row->qty_change >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $row->qty_change >= 0 ? '+' : '' }}{{ number_format((float) $row->qty_change, 2) }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold">{{ number_format((float) $row->qty_after, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Tidak ada data mutasi pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                @elseif($type === 'expiring')
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                            <th class="px-4 py-3 text-left font-semibold">Batch</th>
                            <th class="px-4 py-3 text-left font-semibold">Lokasi</th>
                            <th class="px-4 py-3 text-left font-semibold">Tgl Kedaluwarsa</th>
                            <th class="px-4 py-3 text-right font-semibold">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($rows as $row)
                            <tr>
                                <td class="px-4 py-2.5 font-medium">{{ $row->item?->name }}</td>
                                <td class="px-4 py-2.5 font-mono text-xs">{{ $row->batch_code }}</td>
                                <td class="px-4 py-2.5">{{ $row->location?->code }}</td>
                                <td class="px-4 py-2.5 font-semibold {{ $row->expired_date->isPast() ? 'text-rose-600' : 'text-amber-700' }}">{{ $row->expired_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 text-right font-bold">{{ number_format((float) $row->remaining_qty, 2) }} {{ $row->item?->unit?->symbol }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada batch mendekati kedaluwarsa.</td></tr>
                        @endforelse
                    </tbody>
                @elseif($type === 'stock_in')
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Referensi</th>
                            <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-4 py-3 text-left font-semibold">Supplier</th>
                            <th class="px-4 py-3 text-left font-semibold">Petugas</th>
                            <th class="px-4 py-3 text-center font-semibold">Jumlah Item</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($rows as $row)
                            <tr>
                                <td class="px-4 py-2.5 font-mono text-xs">{{ $row->reference_number }}</td>
                                <td class="px-4 py-2.5">{{ $row->transaction_date?->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5">{{ $row->supplier?->name }}</td>
                                <td class="px-4 py-2.5">{{ $row->user?->name }}</td>
                                <td class="px-4 py-2.5 text-center">{{ $row->items_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada transaksi barang masuk pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                @else
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Referensi</th>
                            <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-4 py-3 text-left font-semibold">Tujuan</th>
                            <th class="px-4 py-3 text-center font-semibold">Status</th>
                            <th class="px-4 py-3 text-left font-semibold">Pemohon</th>
                            <th class="px-4 py-3 text-center font-semibold">Item</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($rows as $row)
                            <tr>
                                <td class="px-4 py-2.5 font-mono text-xs">{{ $row->reference_number }}</td>
                                <td class="px-4 py-2.5">{{ $row->request_date?->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5">{{ $row->destination }}</td>
                                <td class="px-4 py-2.5 text-center uppercase text-xs font-semibold">{{ $row->status }}</td>
                                <td class="px-4 py-2.5">{{ $row->requester?->name }}</td>
                                <td class="px-4 py-2.5 text-center">{{ $row->items_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada transaksi barang keluar pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
