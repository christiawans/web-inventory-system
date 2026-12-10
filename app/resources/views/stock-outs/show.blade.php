@extends('layouts.app')

@section('title', 'Detail Barang Keluar')
@section('page-title', 'Detail Transaksi Barang Keluar')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <div class="text-xs font-mono font-bold text-slate-500">{{ $stockOut->reference_number }}</div>
                <h2 class="text-xl font-bold text-slate-900 mt-0.5">Surat Permintaan &amp; Pengeluaran Bahan</h2>
            </div>
            <div class="flex items-center gap-2">
                @if($stockOut->status === 'approved')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Disetujui (FEFO)</span>
                    <button type="button" onclick="window.print()" class="print:hidden inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-800 text-white text-xs font-semibold rounded-xl hover:bg-slate-700">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>Cetak</span>
                    </button>
                @elseif($stockOut->status === 'rejected')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Ditolak</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Menunggu Persetujuan</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm bg-slate-50 p-4 rounded-xl border border-slate-200/70">
            <div>
                <div class="text-xs text-slate-500">Tanggal Permintaan</div>
                <div class="font-semibold text-slate-800">{{ $stockOut->request_date->format('d/m/Y') }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Tujuan Penggunaan</div>
                <div class="font-semibold text-slate-800">{{ $stockOut->destination }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Pemohon</div>
                <div class="font-semibold text-slate-800">{{ $stockOut->requester?->name }}</div>
            </div>
            @if($stockOut->approver)
                <div>
                    <div class="text-xs text-slate-500">Diproses Oleh</div>
                    <div class="font-semibold text-slate-800">{{ $stockOut->approver->name }} ({{ $stockOut->approved_at?->format('d/m/Y H:i') }})</div>
                </div>
            @endif
            @if($stockOut->rejection_reason)
                <div class="sm:col-span-2">
                    <div class="text-xs text-rose-600 font-semibold">Alasan Penolakan</div>
                    <div class="text-rose-800">{{ $stockOut->rejection_reason }}</div>
                </div>
            @endif
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">SKU</th>
                        <th class="px-4 py-3 text-left font-semibold">Bahan Baku</th>
                        <th class="px-4 py-3 text-right font-semibold">Jumlah Diminta</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($stockOut->items as $line)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $line->item?->sku }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $line->item?->name }}</td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900">{{ number_format((float) $line->qty, 2) }} {{ $line->item?->unit?->symbol }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($stockOut->status === 'pending' && auth()->user()->hasRole('admin', 'petugas_gudang'))
            <div class="print:hidden border-t border-slate-100 pt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                <form method="POST" action="{{ route('stock-outs.approve', $stockOut) }}" onsubmit="return confirm('Setujui permintaan ini dan potong stok batch secara FEFO?')">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        <span>Setujui &amp; Potong Stok (FEFO)</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('stock-outs.reject', $stockOut) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="rejection_reason" required placeholder="Alasan penolakan..."
                           class="flex-1 rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-rose-600 text-white text-sm font-semibold rounded-xl hover:bg-rose-700 transition shrink-0">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                        <span>Tolak</span>
                    </button>
                </form>
            </div>
        @endif

        <div class="print:hidden flex justify-end">
            <a href="{{ route('stock-outs.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900">Kembali ke Daftar</a>
        </div>
    </div>
</div>
@endsection
