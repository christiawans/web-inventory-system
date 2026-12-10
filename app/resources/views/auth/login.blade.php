<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat Datang</h1>
        <p class="text-sm text-slate-500 mt-1">Masuk menggunakan email atau username akun Anda.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="login" class="block text-sm font-semibold text-slate-700 mb-1.5">Email atau Username</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </span>
                <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus autocomplete="username"
                       placeholder="contoh: admin atau admin@fnb.test"
                       class="pl-10 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>
            <x-input-error :messages="$errors->get('login')" class="mt-1.5" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-emerald-600 hover:text-emerald-700" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </span>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       class="pl-10 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-sm text-slate-600">Ingat sesi saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl shadow-sm shadow-emerald-600/20 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition">
            <i data-lucide="log-in" class="w-4 h-4"></i>
            <span>Masuk ke Sistem</span>
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100">
        <div class="flex items-center justify-between text-xs text-slate-500 mb-2.5">
            <span class="font-semibold text-slate-700 flex items-center gap-1.5">
                <i data-lucide="key-round" class="w-3.5 h-3.5 text-amber-600"></i>
                Akun Demo
            </span>
            <span>Password: <code class="bg-slate-100 text-slate-700 px-1.5 py-0.5 rounded font-mono">password</code></span>
        </div>
        <div class="grid grid-cols-3 gap-2 text-center text-xs">
            <button type="button" onclick="document.getElementById('login').value='admin';document.getElementById('password').value='password';"
                    class="p-2 rounded-xl bg-emerald-50/70 hover:bg-emerald-100/80 border border-emerald-200/70 transition text-left">
                <div class="font-bold text-emerald-800">Admin</div>
                <div class="text-[11px] text-emerald-600 font-mono">admin</div>
            </button>
            <button type="button" onclick="document.getElementById('login').value='gudang';document.getElementById('password').value='password';"
                    class="p-2 rounded-xl bg-sky-50/70 hover:bg-sky-100/80 border border-sky-200/70 transition text-left">
                <div class="font-bold text-sky-800">Gudang</div>
                <div class="text-[11px] text-sky-600 font-mono">gudang</div>
            </button>
            <button type="button" onclick="document.getElementById('login').value='staff';document.getElementById('password').value='password';"
                    class="p-2 rounded-xl bg-amber-50/70 hover:bg-amber-100/80 border border-amber-200/70 transition text-left">
                <div class="font-bold text-amber-800">Staff</div>
                <div class="text-[11px] text-amber-600 font-mono">staff</div>
            </button>
        </div>
    </div>
</x-guest-layout>
