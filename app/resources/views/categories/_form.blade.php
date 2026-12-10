<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Kategori <span class="text-rose-500">*</span></label>
        <input type="text" id="code" name="code" value="{{ old('code', $category->code ?? '') }}" required placeholder="Contoh: CAT-DRY"
               class="w-full rounded-lg border-slate-300 text-sm uppercase font-mono focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div class="sm:col-span-2">
        <label for="parent_id" class="block text-sm font-medium text-slate-700 mb-1">Kategori Induk (Opsional)</label>
        <select id="parent_id" name="parent_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <option value="">-- Jadikan Kategori Induk --</option>
            @foreach($parentCategories as $p)
                <option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id ?? '') == $p->id)>{{ $p->name }} ({{ $p->code }})</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Keterangan</label>
        <textarea id="description" name="description" rows="3" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $category->description ?? '') }}</textarea>
    </div>
</div>
