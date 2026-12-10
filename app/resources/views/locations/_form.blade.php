<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Lokasi <span class="text-rose-500">*</span></label>
        <input type="text" id="code" name="code" value="{{ old('code', $location->code ?? '') }}" required placeholder="Contoh: LOC-DRY-A1"
               class="w-full rounded-lg border-slate-300 text-sm uppercase font-mono focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="warehouse_name" class="block text-sm font-medium text-slate-700 mb-1">Nama Gudang <span class="text-rose-500">*</span></label>
        <input type="text" id="warehouse_name" name="warehouse_name" value="{{ old('warehouse_name', $location->warehouse_name ?? '') }}" required placeholder="Contoh: Gudang Utama"
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="rack_code" class="block text-sm font-medium text-slate-700 mb-1">Kode Rak <span class="text-rose-500">*</span></label>
        <input type="text" id="rack_code" name="rack_code" value="{{ old('rack_code', $location->rack_code ?? '') }}" required placeholder="Contoh: DRY-A1"
               class="w-full rounded-lg border-slate-300 text-sm uppercase font-mono focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="zone_type" class="block text-sm font-medium text-slate-700 mb-1">Zona Suhu <span class="text-rose-500">*</span></label>
        <select id="zone_type" name="zone_type" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            @foreach(\App\Models\Location::ZONES as $key => $label)
                <option value="{{ $key }}" @selected(old('zone_type', $location->zone_type ?? 'dry') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="capacity" class="block text-sm font-medium text-slate-700 mb-1">Kapasitas Maksimum <span class="text-rose-500">*</span></label>
        <input type="number" step="0.01" min="0" id="capacity" name="capacity" value="{{ old('capacity', $location->capacity ?? 0) }}" required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    @if(isset($location))
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Terpakai Saat Ini</label>
            <input type="text" value="{{ number_format((float) $location->current_usage, 2) }}" disabled
                   class="w-full rounded-lg border-slate-200 bg-slate-100 text-slate-600 text-sm cursor-not-allowed">
        </div>
    @endif

    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Keterangan</label>
        <textarea id="description" name="description" rows="3" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $location->description ?? '') }}</textarea>
    </div>
</div>
