<div class="px-6 py-10">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-black text-slate-900">Selamat Datang</h2>
        <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest mt-2">Masuk ke Portal Desa Air Itam</p>
    </div>

    <div class="space-y-4">
        @if (session()->has('error'))
            <div class="p-4 bg-rose-50 text-rose-600 rounded-2xl text-xs font-bold">{{ session('error') }}</div>
        @endif

        <div>
            <input type="email" wire:model="email" placeholder="Email"
                class="w-full h-14 px-6 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-emerald-500/10 transition-all font-bold placeholder:text-slate-300">
        </div>
        <div>
            <input type="password" wire:model="password" placeholder="Password"
                class="w-full h-14 px-6 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-emerald-500/10 transition-all font-bold placeholder:text-slate-300">
        </div>

        <button wire:click="login"
            class="w-full h-14 bg-emerald-600 text-white rounded-2xl font-black shadow-lg shadow-emerald-500/30 active:scale-95 transition-all text-sm uppercase tracking-widest">Masuk</button>

        <div class="relative py-4 text-center">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-100"></div>
            </div>
            <span class="relative px-4 bg-white text-[10px] font-black text-slate-300 uppercase">Atau login via</span>
        </div>

        <a href="{{ route('google.login') }}"
            class="w-full h-14 bg-white border border-slate-100 rounded-2xl flex items-center justify-center gap-3 font-black text-slate-700 active:scale-95 transition-all text-sm shadow-sm">
            <img src="https://www.google.com/favicon.ico" class="w-5 h-5">
            Google Account
        </a>

        <p class="text-center text-[10px] font-black uppercase text-slate-400 mt-8">
            Belum punya akun? <a href="/register" class="text-emerald-600">Daftar Sekarang</a>
        </p>
    </div>
</div>