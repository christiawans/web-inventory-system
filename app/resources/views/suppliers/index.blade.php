@extends('layouts.app')

@section('title', 'Data Supplier')
@section('page-title', '07. Data Supplier')

@section('content')
@php $canWrite = auth()->user()->hasRole('admin', 'petugas_gudang'); @endphp
<div class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <form method="GET" action="{{ route('suppliers.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, kontak, izin edar..."
                       class="pl-9 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Status</option>
                <option value="1" @selected(request('status') === '1')>Aktif</option>
                <option value="0" @selected(request('status') === '0')>Nonaktif</option>
            </select>

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('suppliers.index') }}" class="inline-flex items-center gap-1 px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        @if($canWrite)
            <a href="{{ route('suppliers.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition shadow-xs shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Supplier</span>
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Kode &amp; Nama Supplier</th>
                        <th class="px-4 py-3 text-left font-semibold">Kontak</th>
                        <th class="px-4 py-3 text-left font-semibold">Izin Edar / Sertifikasi</th>
                        <th class="px-4 py-3 text-center font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $supplier->name }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $supplier->code }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                <div class="font-medium text-slate-700">{{ $supplier->contact_person ?: '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $supplier->phone ?: '-' }} {{ $supplier->email ? '• ' . $supplier->email : '' }}</div>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $supplier->permit_number ?: '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $supplier->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $supplier->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if($canWrite)
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 font-semibold">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Ubah</span>
                                        </a>
                                        <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline" onsubmit="return confirm('Hapus atau nonaktifkan supplier {{ $supplier->name }}?')">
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
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                <div>Tidak ada data supplier ditemukan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suppliers->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $suppliers->links() }}</div>
        @endif
    </div>
</div>
@endsection
