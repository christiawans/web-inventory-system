<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username <span class="text-rose-500">*</span></label>
        <input type="text" id="username" name="username" value="{{ old('username', $user->username ?? '') }}" required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Role / Hak Akses <span class="text-rose-500">*</span></label>
        <select id="role" name="role" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            @foreach(\App\Models\User::ROLES as $key => $label)
                <option value="{{ $key }}" @selected(old('role', $user->role ?? 'staff') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
            Kata Sandi @if(!isset($user))<span class="text-rose-500">*</span>@else<span class="text-xs text-slate-400">(kosongkan jika tidak diubah)</span>@endif
        </label>
        <input type="password" id="password" name="password" {{ isset($user) ? '' : 'required' }}
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
        <input type="password" id="password_confirmation" name="password_confirmation" {{ isset($user) ? '' : 'required' }}
               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
</div>

<div class="mt-4">
    <label class="inline-flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))
               class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
        <span class="text-sm text-slate-700">Akun Aktif</span>
    </label>
</div>
