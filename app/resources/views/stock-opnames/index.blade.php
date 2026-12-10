@extends('layouts.app')

@section('title', 'Stock Opname')
@section('page-title', '12. Stock Opname')

@section('content')
@php $canWrite = auth()->user()->hasRole('admin', 'petugas_gudang'); @endphp
<div class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <form method="GET" action="{{ route('stock-opnames.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative w-full sm:w-52">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Opname..."
                       class="pl-9 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <select name="location_id" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Lokasi</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->code }} ({{ $loc->warehouse_name }})</option>
                @endforeach
            </select>

            <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Status</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                <option value="submitted" @selected(request('status') === 'submitted')>Submitted (Menunggu Review)</option>
                <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak / Ditutup</option>
            </select>

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
        </form>

        @if($canWrite)
            <a href="{{ route('stock-opnames.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Buat Sesi Opname</span>
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">No. Opname</th>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Lokasi / Rak</th>
                        <th class="px-4 py-3 text-center font-semibold">Item</th>
                        <th class="px-4 py-3 text-center font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Dibuat Oleh</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($opnames as $opname)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono font-semibold text-slate-800">{{ $opname->opname_number }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $opname->opname_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $opname->location?->code }} — {{ $opname->location?->warehouse_name }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $opname->items_count }} item</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($opname->status === 'approved')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Disetujui</span>
                                @elseif($opname->status === 'rejected')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Ditolak</span>
                                @elseif($opname->status === 'submitted')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">Submitted</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Draft</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $opname->creator?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('stock-opnames.show', $opname) }}" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 font-semibold">
                                    <i data-lucide="clipboard-list" class="w-3.5 h-3.5"></i>
                                    <span>Buka Sesi</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                <div>Belum ada sesi stock opname.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($opnames->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $opnames->links() }}</div>
        @endif
    </div>
</div>
@endsection
