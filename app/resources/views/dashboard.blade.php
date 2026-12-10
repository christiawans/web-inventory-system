@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', '02. Dashboard Inventaris F&B')

@section('content')
<div class="space-y-6">
    <!-- Period Filter & Quick Actions -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
            <select name="period" onchange="if(this.value !== 'custom') this.form.submit()"
                    class="rounded-xl border-slate-300 text-sm font-medium focus:border-emerald-600 focus:ring-emerald-600">
                <option value="month" @selected($period === 'month')>Bulan Ini</option>
                <option value="week" @selected($period === 'week')>7 Hari Terakhir</option>
                <option value="custom" @selected($period === 'custom')>Rentang Tanggal</option>
            </select>

            <input type="date" name="start_date" value="{{ $from->toDateString() }}"
                   class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            <span class="text-slate-400 text-sm">s/d</span>
            <input type="date" name="end_date" value="{{ $to->toDateString() }}"
                   class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">

            <button type="submit" onclick="this.form.period.value='custom'"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="calendar-range" class="w-4 h-4"></i>
                <span>Terapkan</span>
            </button>
        </form>

        <div class="flex flex-wrap items-center gap-2">
            @if(auth()->user()->hasRole('admin', 'petugas_gudang'))
                <a href="{{ route('stock-ins.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                    <i data-lucide="arrow-down-to-line" class="w-4 h-4"></i>
                    <span>Barang Masuk</span>
                </a>
            @endif
            <a href="{{ route('stock-outs.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-amber-600 text-white text-sm font-semibold rounded-xl hover:bg-amber-700 transition">
                <i data-lucide="arrow-up-from-line" class="w-4 h-4"></i>
                <span>Ajukan Barang Keluar</span>
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <a href="{{ route('items.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-emerald-300 hover:shadow-md transition shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Bahan Baku Aktif</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-3">{{ $totalItems }}</div>
            <div class="text-xs text-emerald-600 font-medium mt-1">Master Item &rarr;</div>
        </a>

        <a href="{{ route('stock-ins.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-sky-300 hover:shadow-md transition shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Barang Masuk</span>
                <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <i data-lucide="arrow-down-to-line" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-3">{{ $stockInCount }}</div>
            <div class="text-xs text-sky-600 font-medium mt-1">Transaksi periode ini &rarr;</div>
        </a>

        <a href="{{ route('stock-outs.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-teal-300 hover:shadow-md transition shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Barang Keluar</span>
                <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                    <i data-lucide="arrow-up-from-line" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-3">{{ $stockOutCount }}</div>
            <div class="text-xs text-slate-500 mt-1">
                @if($pendingStockOuts > 0)
                    <span class="text-amber-600 font-semibold">{{ $pendingStockOuts }} menunggu persetujuan</span>
                @else
                    <span>Disetujui periode ini</span>
                @endif
            </div>
        </a>

        <a href="{{ route('stock-movements.index', ['stock_status' => 'low']) }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-amber-300 hover:shadow-md transition shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Stok Menipis</span>
                <span class="w-9 h-9 rounded-xl {{ $lowStockCount > 0 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="text-2xl font-extrabold {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-3">{{ $lowStockCount }}</div>
            <div class="text-xs text-amber-600 font-medium mt-1">Di bawah minimum &rarr;</div>
        </a>

        <a href="{{ route('reports.index', ['type' => 'expiring']) }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-rose-300 hover:shadow-md transition shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kedaluwarsa</span>
                <span class="w-9 h-9 rounded-xl {{ $expiringCount > 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center">
                    <i data-lucide="calendar-x-2" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="text-2xl font-extrabold {{ $expiringCount > 0 ? 'text-rose-600' : 'text-emerald-600' }} mt-3">{{ $expiringCount }}</div>
            <div class="text-xs text-rose-600 font-medium mt-1">&le; {{ $warningDays }} hari lagi &rarr;</div>
        </a>
    </div>

    <!-- Chart -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Grafik Arus Barang Masuk &amp; Keluar</h2>
                <p class="text-xs text-slate-500">Periode {{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</p>
            </div>
        </div>
        <div class="h-72">
            <canvas id="movementChart"></canvas>
        </div>
    </div>

    <!-- Quick Alert Panels -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Low Stock Panel -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </span>
                    <h3 class="font-bold text-slate-800 text-sm">Peringatan Stok Minimum</h3>
                </div>
                <a href="{{ route('stock-movements.index', ['stock_status' => 'low']) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($lowStockItems as $item)
                    <a href="{{ route('items.show', $item) }}" class="px-5 py-3 flex items-center justify-between hover:bg-slate-50 transition">
                        <div>
                            <div class="font-semibold text-sm text-slate-800">{{ $item->name }}</div>
                            <div class="text-xs text-slate-500 font-mono">{{ $item->sku }} • {{ $item->category?->name }}</div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->current_stock <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ number_format((float) $item->current_stock, 2) }} / Min {{ number_format((float) $item->min_stock, 2) }} {{ $item->unit?->symbol }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">
                        <i data-lucide="check-circle-2" class="w-7 h-7 mx-auto text-emerald-400 mb-1.5"></i>
                        <div>Semua stok bahan baku berada di atas batas minimum.</div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Expiring Soon Panel -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center">
                        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                    </span>
                    <h3 class="font-bold text-slate-800 text-sm">Batch Mendekati Kedaluwarsa (&le; {{ $warningDays }} Hari)</h3>
                </div>
                <a href="{{ route('reports.index', ['type' => 'expiring']) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Laporan &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($expiringBatches as $batch)
                    <a href="{{ route('stock-movements.index', ['item_id' => $batch->item_id]) }}" class="px-5 py-3 flex items-center justify-between hover:bg-slate-50 transition">
                        <div>
                            <div class="font-semibold text-sm text-slate-800">{{ $batch->item?->name }}</div>
                            <div class="text-xs text-slate-500">Batch <span class="font-mono">{{ $batch->batch_code }}</span> • {{ $batch->location?->code }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold {{ $batch->expired_date->isPast() ? 'text-rose-600' : 'text-amber-700' }}">
                                {{ $batch->expired_date->format('d/m/Y') }}
                            </div>
                            <div class="text-[11px] text-slate-500">Sisa: {{ number_format((float) $batch->remaining_qty, 2) }} {{ $batch->item?->unit?->symbol }}</div>
                        </div>
                    </a>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">
                        <i data-lucide="shield-check" class="w-7 h-7 mx-auto text-emerald-400 mb-1.5"></i>
                        <div>Tidak ada batch yang mendekati kedaluwarsa.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('movementChart');
    if (!ctx || typeof window.Chart === 'undefined') return;

    new window.Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: @json($chartIn),
                    backgroundColor: 'rgba(5, 150, 105, 0.85)',
                    borderRadius: 6,
                },
                {
                    label: 'Barang Keluar',
                    data: @json($chartOut),
                    backgroundColor: 'rgba(217, 119, 6, 0.85)',
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>
@endsection
