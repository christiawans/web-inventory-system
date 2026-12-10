@extends('layouts.app')

@section('title', 'Audit Log')
@section('page-title', '16. Audit Log Aktivitas')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col xl:flex-row xl:items-end xl:justify-between gap-3">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="flex flex-wrap items-end gap-2.5 flex-1">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Modul</label>
                <select name="module" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" @selected(request('module') === $mod)>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Aksi</label>
                <select name="action" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="">Semua Aksi</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" @selected(request('action') === $act)>{{ $act }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Pengguna</label>
                <select name="user_id" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Dari</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-700 transition">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
        </form>

        <a href="{{ route('audit-logs.export', request()->query()) }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition shrink-0">
            <i data-lucide="download" class="w-4 h-4"></i>
            <span>Ekspor CSV</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Waktu</th>
                        <th class="px-4 py-3 text-left font-semibold">Pelaku &amp; IP</th>
                        <th class="px-4 py-3 text-left font-semibold">Modul &amp; Aksi</th>
                        <th class="px-4 py-3 text-left font-semibold">Ringkasan Perubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/70 align-top">
                            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">
                                {{ $log->created_at?->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $log->user?->name ?? 'System' }}</div>
                                <div class="text-xs font-mono text-slate-400">{{ $log->ip_address ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-md text-xs font-mono bg-slate-100 text-slate-700">{{ $log->module }}</span>
                                <span class="ml-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">{{ $log->action }}</span>
                                @if($log->record_id)
                                    <div class="text-[11px] text-slate-400 mt-0.5">ID: #{{ $log->record_id }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs space-y-1 max-w-md">
                                @if($log->old_values)
                                    <div class="text-rose-700 bg-rose-50/70 px-2 py-1 rounded font-mono break-all">
                                        Lama: {{ json_encode($log->old_values, JSON_UNESCAPED_UNICODE) }}
                                    </div>
                                @endif
                                @if($log->new_values)
                                    <div class="text-emerald-700 bg-emerald-50/70 px-2 py-1 rounded font-mono break-all">
                                        Baru: {{ json_encode($log->new_values, JSON_UNESCAPED_UNICODE) }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-slate-500">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                <div>Belum ada catatan audit log.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
