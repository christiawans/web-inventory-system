<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Satuan <span class="text-rose-500">*</span></label>
        <input type="text" id="code" name="code" value="{{ old('code', $unit->code ?? '') }}" required placeholder="Contoh: kg"
               class="w-full rounded-lg border-slate-300 text-sm font-mono focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="symbol" class="block text-sm font-medium text-slate-700 mb-1">Simbol <span class="text-rose-500">*</span></label>
        <input type="text" id="symbol" name="symbol" value="{{ old('symbol', $unit->symbol ?? '') }}" required placeholder="Contoh: kg"
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Satuan <span class="text-rose-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $unit->name ?? '') }}" required placeholder="Contoh: Kilogram"
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="unit_type" class="block text-sm font-medium text-slate-700 mb-1">Tipe Satuan <span class="text-rose-500">*</span></label>
        <select id="unit_type" name="unit_type" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            @foreach(\App\Models\Unit::TYPES as $key => $label)
                <option value="{{ $key }}" @selected(old('unit_type', $unit->unit_type ?? 'weight') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
