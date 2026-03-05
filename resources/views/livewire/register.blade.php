<div class="px-6 py-10">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-black text-slate-900">Daftar Akun</h2>
        <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest mt-2">Bergabung dengan Warga Air Itam
        </p>
    </div>

    <div class="space-y-4">
        <div>
            <input type="text" wire:model="name" placeholder="Nama Lengkap"
                class="w-full h-14 px-6 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-emerald-500/10 transition-all font-bold placeholder:text-slate-300">
        </div>
        <div>
            <input type="email" wire:model="email" placeholder="Email"
                class="w-full h-14 px-6 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-emerald-500/10 transition-all font-bold placeholder:text-slate-300">
        </div>
        <div>
            <input type="password" wire:model="password" placeholder="Password"
                class="w-full h-14 px-6 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-emerald-500/10 transition-all font-bold placeholder:text-slate-300">
        </div>

        <div class="grid grid-cols-2 gap-4 py-2">
            <button wire:click="$set('role', 'buyer')"
                class="h-14 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all {{ $role === 'buyer' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/30' : 'bg-slate-50 text-slate-400 border border-slate-100' }}">Pembeli
                / Warga</button>
            <button wire:click="$set('role', 'seller')"
                class="h-14 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all {{ $role === 'seller' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/30' : 'bg-slate-50 text-slate-400 border border-slate-100' }}">Penjual
                / UMKM</button>
        </div>

        <button wire:click="register"
            class="w-full h-14 bg-emerald-600 text-white rounded-2xl font-black shadow-lg shadow-emerald-500/30 active:scale-95 transition-all text-sm uppercase tracking-widest">Daftar</button>

        <p class="text-center text-[10px] font-black uppercase text-slate-400 mt-8">
            Sudah punya akun? <a href="/login" class="text-emerald-600">Masuk Sini</a>
        </p>
    </div>
</div>