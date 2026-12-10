@extends('layouts.app')

@section('title', 'Satuan Bahan Baku')
@section('page-title', '06. Satuan Bahan Baku')

@section('content')
@php $canWrite = auth()->user()->hasRole('admin', 'petugas_gudang'); @endphp
<div class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <form method="GET" action="{{ route('units.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, simbol, atau nama..."
                       class="pl-9 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <select name="unit_type" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Tipe</option>
                @foreach(\App\Models\Unit::TYPES as $key => $label)
                    <option value="{{ $key }}" @selected(request('unit_type') === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['search', 'unit_type']))
                <a href="{{ route('units.index') }}" class="inline-flex items-center gap-1 px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        @if($canWrite)
            <a href="{{ route('units.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition shadow-xs shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Satuan</span>
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Kode</th>
                        <th class="px-4 py-3 text-left font-semibold">Simbol</th>
                        <th class="px-4 py-3 text-left font-semibold">Nama Satuan</th>
                        <th class="px-4 py-3 text-left font-semibold">Tipe</th>
                        <th class="px-4 py-3 text-center font-semibold">Pemakaian</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($units as $unit)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $unit->code }}</td>
                            <td class="px-4 py-3 font-bold text-emerald-700">{{ $unit->symbol }}</td>
                            <td class="px-4 py-3 text-slate-800 font-medium">{{ $unit->name }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-50 text-sky-700">{{ $unit->typeLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">{{ $unit->items_count }} item</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if($canWrite)
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('units.edit', $unit) }}" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 font-semibold">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Ubah</span>
                                        </a>
                                        <form method="POST" action="{{ route('units.destroy', $unit) }}" class="inline" onsubmit="return confirm('Hapus satuan {{ $unit->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:text-rose-800 font-semibold">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Hanya baca</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                <div>Tidak ada satuan ditemukan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($units->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $units->links() }}</div>
        @endif
    </div>
</div>
@endsection
