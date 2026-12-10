@extends('layouts.app')

@section('title', 'Transaksi Barang Masuk')
@section('page-title', '09. Transaksi Barang Masuk')

@section('content')
@php $canWrite = auth()->user()->hasRole('admin', 'petugas_gudang'); @endphp
<div class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
        <form method="GET" action="{{ route('stock-ins.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative w-full sm:w-52">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. referensi..."
                       class="pl-9 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <select name="supplier_id" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>

            <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['search', 'supplier_id', 'date_from', 'date_to']))
                <a href="{{ route('stock-ins.index') }}" class="inline-flex items-center gap-1 px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        @if($canWrite)
            <a href="{{ route('stock-ins.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition shadow-xs shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Catat Barang Masuk</span>
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">No. Referensi</th>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Supplier</th>
                        <th class="px-4 py-3 text-center font-semibold">Jumlah Item</th>
                        <th class="px-4 py-3 text-left font-semibold">Petugas</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($stockIns as $in)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono font-semibold text-emerald-700">{{ $in->reference_number }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $in->transaction_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $in->supplier?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-50 text-sky-700">{{ $in->items_count }} item</span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $in->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('stock-ins.show', $in) }}" class="inline-flex items-center gap-1 text-sky-600 hover:text-sky-800 font-semibold">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Bukti Penerimaan</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                <div>Belum ada transaksi barang masuk.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($stockIns->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $stockIns->links() }}</div>
        @endif
    </div>
</div>
@endsection
