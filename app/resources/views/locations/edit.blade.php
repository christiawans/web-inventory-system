@extends('layouts.app')

@section('title', 'Ubah Lokasi')
@section('page-title', 'Ubah Data Lokasi / Gudang')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ route('locations.update', $location) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('locations._form', ['location' => $location])

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('locations.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition">
                Perbarui Lokasi
            </button>
        </div>
    </form>
</div>
@endsection
