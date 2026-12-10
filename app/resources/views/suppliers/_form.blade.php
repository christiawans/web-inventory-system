<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Supplier <span class="text-rose-500">*</span></label>
        <input type="text" id="code" name="code" value="{{ old('code', $supplier->code ?? '') }}" required placeholder="Contoh: SUP-001"
               class="w-full rounded-lg border-slate-300 text-sm uppercase font-mono focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Supplier <span class="text-rose-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $supplier->name ?? '') }}" required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="contact_person" class="block text-sm font-medium text-slate-700 mb-1">Nama Kontak (PIC)</label>
        <input type="text" id="contact_person" name="contact_person" value="{{ old('contact_person', $supplier->contact_person ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $supplier->phone ?? '') }}" placeholder="021-xxxxxxx"
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $supplier->email ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="permit_number" class="block text-sm font-medium text-slate-700 mb-1">Nomor Izin Edar / Sertifikasi</label>
        <input type="text" id="permit_number" name="permit_number" value="{{ old('permit_number', $supplier->permit_number ?? '') }}" placeholder="BPOM / NKV / PIRT"
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div class="sm:col-span-2">
        <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
        <textarea id="address" name="address" rows="3" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('address', $supplier->address ?? '') }}</textarea>
    </div>
</div>

<div class="mt-4">
    <label class="inline-flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $supplier->is_active ?? true))
               class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
        <span class="text-sm text-slate-700">Supplier Aktif</span>
    </label>
</div>
