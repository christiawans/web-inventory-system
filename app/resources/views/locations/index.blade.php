@extends('layouts.app')

@section('title', 'Data Lokasi & Gudang')
@section('page-title', '08. Data Lokasi / Gudang')

@section('content')
@php $canWrite = auth()->user()->hasRole('admin', 'petugas_gudang'); @endphp
<div class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <form method="GET" action="{{ route('locations.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama gudang, atau rak..."
                       class="pl-9 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <select name="zone_type" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Zona Suhu</option>
                @foreach(\App\Models\Location::ZONES as $key => $label)
                    <option value="{{ $key }}" @selected(request('zone_type') === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['search', 'zone_type']))
                <a href="{{ route('locations.index') }}" class="inline-flex items-center gap-1 px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        @if($canWrite)
            <a href="{{ route('locations.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition shadow-xs shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Lokasi</span>
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Kode Lokasi</th>
                        <th class="px-4 py-3 text-left font-semibold">Gudang &amp; Rak</th>
                        <th class="px-4 py-3 text-left font-semibold">Zona Suhu</th>
                        <th class="px-4 py-3 text-right font-semibold">Kapasitas</th>
                        <th class="px-4 py-3 text-right font-semibold">Terpakai</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($locations as $location)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $location->code }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $location->warehouse_name }}</div>
                                <div class="text-xs text-slate-500">Rak: {{ $location->rack_code }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                    {{ $location->zone_type === 'dry' ? 'bg-amber-100 text-amber-800' : ($location->zone_type === 'chiller' ? 'bg-sky-100 text-sky-800' : 'bg-indigo-100 text-indigo-800') }}">
                                    {{ $location->zoneLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-slate-700 font-medium">{{ number_format((float) $location->capacity, 2) }}</td>
                            <td class="px-4 py-3 text-right text-slate-600">{{ number_format((float) $location->current_usage, 2) }}</td>
                            <td class="px-4 py-3 text-right">
                                @if($canWrite)
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('locations.edit', $location) }}" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 font-semibold">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Ubah</span>
                                        </a>
                                        <form method="POST" action="{{ route('locations.destroy', $location) }}" class="inline" onsubmit="return confirm('Hapus lokasi {{ $location->code }}?')">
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
                                <div>Tidak ada lokasi ditemukan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($locations->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $locations->links() }}</div>
        @endif
    </div>
</div>
@endsection
