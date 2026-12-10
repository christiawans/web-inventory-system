@extends('layouts.app')

@section('title', 'Transaksi Barang Keluar')
@section('page-title', '10. Transaksi Barang Keluar')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
        <form method="GET" action="{{ route('stock-outs.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative w-full sm:w-56">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. referensi atau tujuan..."
                       class="pl-9 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Menunggu Persetujuan</option>
                <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
            </select>

            <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                <a href="{{ route('stock-outs.index') }}" class="inline-flex items-center gap-1 px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        <a href="{{ route('stock-outs.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-amber-600 text-white text-sm font-semibold rounded-xl hover:bg-amber-700 transition shadow-xs shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Ajukan Barang Keluar</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">No. Referensi</th>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Tujuan Penggunaan</th>
                        <th class="px-4 py-3 text-center font-semibold">Item</th>
                        <th class="px-4 py-3 text-center font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Pemohon</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($stockOuts as $out)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono font-semibold text-slate-800">{{ $out->reference_number }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $out->request_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $out->destination }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $out->items_count }} item</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($out->status === 'approved')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Disetujui</span>
                                @elseif($out->status === 'rejected')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $out->requester?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('stock-outs.show', $out) }}" class="inline-flex items-center gap-1 text-sky-600 hover:text-sky-800 font-semibold">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>{{ $out->status === 'pending' && auth()->user()->hasRole('admin', 'petugas_gudang') ? 'Tinjau' : 'Detail' }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                <div>Belum ada pengajuan barang keluar.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($stockOuts->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $stockOuts->links() }}</div>
        @endif
    </div>
</div>
@endsection
