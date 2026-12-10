@extends('layouts.app')

@section('title', 'Detail Stock Opname')
@section('page-title', 'Sesi Stock Opname: ' . $stockOpname->opname_number)

@section('content')
@php $canWrite = auth()->user()->hasRole('admin', 'petugas_gudang'); @endphp
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <div class="text-xs font-mono font-bold text-slate-500">{{ $stockOpname->opname_number }}</div>
                <h2 class="text-xl font-bold text-slate-900">{{ $stockOpname->location?->warehouse_name }} — {{ $stockOpname->location?->rack_code }}</h2>
            </div>
            <div>
                @if($stockOpname->status === 'approved')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Disetujui &amp; Disesuaikan</span>
                @elseif($stockOpname->status === 'rejected')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Ditutup Tanpa Penyesuaian</span>
                @elseif($stockOpname->status === 'submitted')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800">Menunggu Persetujuan</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Draft (Input Hitung Fisik)</span>
                @endif
            </div>
        </div>

        @if($stockOpname->status === 'draft' && $canWrite)
            <form method="POST" action="{{ route('stock-opnames.counts', $stockOpname) }}" class="space-y-4">
                @csrf
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                                <th class="px-4 py-3 text-right font-semibold">Stok Sistem</th>
                                <th class="px-4 py-3 text-right font-semibold">Stok Fisik</th>
                                <th class="px-4 py-3 text-left font-semibold">Alasan Selisih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($stockOpname->items as $line)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-slate-800">{{ $line->item?->name }}</div>
                                        <div class="text-xs font-mono text-slate-500">{{ $line->item?->sku }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-700">
                                        {{ number_format((float) $line->system_stock, 2) }} {{ $line->item?->unit?->symbol }}
                                    </td>
                                    <td class="px-4 py-3 text-right w-40">
                                        <input type="number" step="0.01" min="0"
                                               name="counts[{{ $line->id }}][physical_stock]"
                                               value="{{ old("counts.{$line->id}.physical_stock", $line->physical_stock ?? $line->system_stock) }}"
                                               required
                                               class="w-full text-right rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" name="counts[{{ $line->id }}][reason]"
                                               value="{{ old("counts.{$line->id}.reason", $line->reason) }}"
                                               placeholder="Opsional (mis. susut / rusak)"
                                               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-sky-600 text-white text-sm font-semibold rounded-xl hover:bg-sky-700 transition">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Ajukan Hasil Hitung</span>
                    </button>
                </div>
            </form>
        @else
            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                            <th class="px-4 py-3 text-right font-semibold">Stok Sistem</th>
                            <th class="px-4 py-3 text-right font-semibold">Stok Fisik</th>
                            <th class="px-4 py-3 text-right font-semibold">Selisih</th>
                            <th class="px-4 py-3 text-left font-semibold">Alasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($stockOpname->items as $line)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $line->item?->name }}</td>
                                <td class="px-4 py-3 text-right text-slate-600">{{ number_format((float) $line->system_stock, 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-800">{{ number_format((float) $line->physical_stock, 2) }}</td>
                                <td class="px-4 py-3 text-right font-bold {{ $line->difference == 0 ? 'text-slate-500' : ($line->difference > 0 ? 'text-emerald-600' : 'text-rose-600') }}">
                                    {{ $line->difference > 0 ? '+' : '' }}{{ number_format((float) $line->difference, 2) }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $line->reason ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($stockOpname->status === 'submitted' && $canWrite)
                <div class="border-t border-slate-100 pt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <form method="POST" action="{{ route('stock-opnames.approve', $stockOpname) }}" onsubmit="return confirm('Setujui penyesuaian stok ini?')">
                        @csrf
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            <span>Setujui &amp; Sesuaikan Stok</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('stock-opnames.reject', $stockOpname) }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="notes" placeholder="Catatan penolakan (opsional)"
                               class="flex-1 rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-rose-600 text-white text-sm font-semibold rounded-xl hover:bg-rose-700 transition shrink-0">
                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                            <span>Tolak</span>
                        </button>
                    </form>
                </div>
            @endif
        @endif

        <div class="flex justify-end">
            <a href="{{ route('stock-opnames.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900">Kembali ke Daftar</a>
        </div>
    </div>
</div>
@endsection
