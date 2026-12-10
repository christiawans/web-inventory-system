<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="sku" class="block text-sm font-medium text-slate-700 mb-1">Kode SKU <span class="text-rose-500">*</span></label>
        <input type="text" id="sku" name="sku" value="{{ old('sku', $item->sku ?? '') }}" required placeholder="Contoh: RM-FLR-001"
               class="w-full rounded-lg border-slate-300 text-sm uppercase font-mono focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Bahan Baku <span class="text-rose-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $item->name ?? '') }}" required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
        <select id="category_id" name="category_id" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $item->category_id ?? '') == $cat->id)>
                    {{ $cat->parent ? $cat->parent->name . ' → ' : '' }}{{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="unit_id" class="block text-sm font-medium text-slate-700 mb-1">Satuan <span class="text-rose-500">*</span></label>
        <select id="unit_id" name="unit_id" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <option value="">-- Pilih Satuan --</option>
            @foreach($units as $unit)
                <option value="{{ $unit->id }}" @selected(old('unit_id', $item->unit_id ?? '') == $unit->id)>
                    {{ $unit->name }} ({{ $unit->symbol }})
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="default_location_id" class="block text-sm font-medium text-slate-700 mb-1">Lokasi Penyimpanan Default</label>
        <select id="default_location_id" name="default_location_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <option value="">-- Tidak Ditentukan --</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" @selected(old('default_location_id', $item->default_location_id ?? '') == $loc->id)>
                    {{ $loc->warehouse_name }} — {{ $loc->rack_code }} ({{ strtoupper($loc->zone_type) }})
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="shelf_life_days" class="block text-sm font-medium text-slate-700 mb-1">Masa Simpan (Hari)</label>
        <input type="number" id="shelf_life_days" name="shelf_life_days" min="1" value="{{ old('shelf_life_days', $item->shelf_life_days ?? '') }}" placeholder="Contoh: 180"
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="min_stock" class="block text-sm font-medium text-slate-700 mb-1">Batas Stok Minimum <span class="text-rose-500">*</span></label>
        <input type="number" step="0.01" min="0" id="min_stock" name="min_stock" value="{{ old('min_stock', $item->min_stock ?? 0) }}" required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    @if(isset($item))
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Stok Saat Ini (Read-Only)</label>
            <input type="text" value="{{ number_format((float) $item->current_stock, 2) }} {{ $item->unit?->symbol }}" disabled
                   class="w-full rounded-lg border-slate-200 bg-slate-100 text-slate-600 text-sm cursor-not-allowed">
            <p class="text-[11px] text-slate-400 mt-1">Stok hanya berubah melalui Transaksi Masuk, Keluar, atau Stock Opname.</p>
        </div>
    @endif
</div>

<div class="mt-4">
    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Keterangan</label>
    <textarea id="description" name="description" rows="3" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $item->description ?? '') }}</textarea>
</div>

<div class="mt-4">
    <label class="inline-flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))
               class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
        <span class="text-sm text-slate-700">Bahan Baku Aktif</span>
    </label>
</div>
