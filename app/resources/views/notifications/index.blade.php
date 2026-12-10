@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-title', '14. Pusat Notifikasi')

@section('content')
<div class="space-y-4 max-w-4xl">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('notifications.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="filter" onchange="this.form.submit()" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="" @selected(!request('filter'))>Semua Notifikasi</option>
                <option value="unread" @selected(request('filter') === 'unread')>Belum Dibaca</option>
            </select>

            <select name="type" onchange="this.form.submit()" class="rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">Semua Tipe</option>
                <option value="low_stock" @selected(request('type') === 'low_stock')>Stok Minimum</option>
                <option value="expiring_soon" @selected(request('type') === 'expiring_soon')>Mendekati Kedaluwarsa</option>
                <option value="transaction" @selected(request('type') === 'transaction')>Transaksi</option>
                <option value="opname" @selected(request('type') === 'opname')>Stock Opname</option>
            </select>
        </form>

        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-xl hover:bg-emerald-700 transition">
                <i data-lucide="check-check" class="w-4 h-4"></i>
                <span>Tandai Semua Dibaca</span>
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm divide-y divide-slate-100 overflow-hidden">
        @forelse($notifications as $notif)
            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $notif->is_read ? 'bg-white' : 'bg-emerald-50/40' }}">
                <div class="flex items-start gap-3.5">
                    <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0
                        {{ $notif->type === 'low_stock' ? 'bg-amber-100 text-amber-700' : ($notif->type === 'expiring_soon' ? 'bg-rose-100 text-rose-700' : ($notif->type === 'opname' ? 'bg-indigo-100 text-indigo-700' : 'bg-sky-100 text-sky-700')) }}">
                        <i data-lucide="{{ $notif->type === 'low_stock' ? 'alert-triangle' : ($notif->type === 'expiring_soon' ? 'calendar-x-2' : ($notif->type === 'opname' ? 'clipboard-check' : 'bell-ring')) }}" class="w-4 h-4"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-sm text-slate-900">{{ $notif->title }}</span>
                            @if(! $notif->is_read)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white">Baru</span>
                            @endif
                        </div>
                        <p class="text-sm text-slate-600 mt-0.5">{{ $notif->message }}</p>
                        <div class="text-xs text-slate-400 mt-1">{{ $notif->created_at?->diffForHumans() }}</div>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <form method="POST" action="{{ route('notifications.read', $notif) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold {{ $notif->action_url ? 'bg-sky-50 text-sky-700 hover:bg-sky-100' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} transition">
                            <i data-lucide="{{ $notif->action_url ? 'external-link' : 'check' }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $notif->action_url ? 'Buka & Tandai Dibaca' : 'Tandai Dibaca' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-slate-500">
                <i data-lucide="bell-off" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                <div>Belum ada notifikasi untuk Anda.</div>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
