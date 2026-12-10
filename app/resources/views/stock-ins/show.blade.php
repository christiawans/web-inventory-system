@extends('layouts.app')

@section('title', 'Bukti Penerimaan Barang')
@section('page-title', 'Bukti Penerimaan Barang Masuk')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
        <div>
            <div class="text-xs font-mono text-emerald-600 font-bold">{{ $stockIn->reference_number }}</div>
            <h2 class="text-xl font-bold text-slate-900 mt-0.5">Bukti Penerimaan Bahan Baku</h2>
        </div>
        <button type="button" onclick="window.print()" class="print:hidden inline-flex items-center gap-2 px-4 py-2 bg-slate-800 text-white text-xs font-semibold rounded-xl hover:bg-slate-700 transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Bukti</span>
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm bg-slate-50 p-4 rounded-xl border border-slate-200/70">
        <div>
            <div class="text-xs text-slate-500">Tanggal Transaksi</div>
            <div class="font-semibold text-slate-800">{{ $stockIn->transaction_date->format('d/m/Y') }}</div>
        </div>
        <div>
            <div class="text-xs text-slate-500">Supplier</div>
            <div class="font-semibold text-slate-800">{{ $stockIn->supplier?->name }}</div>
        </div>
        <div>
            <div class="text-xs text-slate-500">Dicatat Oleh</div>
            <div class="font-semibold text-slate-800">{{ $stockIn->user?->name }}</div>
        </div>
        @if($stockIn->notes)
            <div class="sm:col-span-3">
                <div class="text-xs text-slate-500">Catatan</div>
                <div class="text-slate-700">{{ $stockIn->notes }}</div>
            </div>
        @endif
    </div>

    <div class="overflow-x-auto border border-slate-200 rounded-xl">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                    <th class="px-4 py-3 text-left font-semibold">Batch</th>
                    <th class="px-4 py-3 text-left font-semibold">Lokasi</th>
                    <th class="px-4 py-3 text-left font-semibold">Kedaluwarsa</th>
                    <th class="px-4 py-3 text-right font-semibold">Jumlah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($stockIn->items as $line)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $line->item?->name }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $line->batch_code }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $line->location?->code }} ({{ $line->location?->warehouse_name }})</td>
                        <td class="px-4 py-3 text-slate-600">{{ $line->expired_date ? $line->expired_date->format('d/m/Y') : '-' }}</td>
                        <td class="px-4 py-3 text-right font-bold text-emerald-700">+{{ number_format((float) $line->qty, 2) }} {{ $line->item?->unit?->symbol }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="print:hidden flex justify-end">
        <a href="{{ route('stock-ins.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900">Kembali ke Daftar</a>
    </div>
</div>
@endsection
