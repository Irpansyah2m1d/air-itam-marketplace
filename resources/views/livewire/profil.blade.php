<div class="px-4 py-10 pb-20">
    <div
        class="relative bg-white rounded-[3rem] border border-slate-50 p-8 shadow-2xl shadow-slate-200/60 overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/5 rounded-full -mr-16 -mt-16 blur-3xl"></div>
        <div class="relative flex flex-col items-center">
            <div class="relative group">
                <div
                    class="w-28 h-28 rounded-[2.5rem] bg-slate-100 border-4 border-white shadow-xl overflow-hidden group-hover:scale-110 transition-transform duration-700">
                    <img src="{{ $user->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . $user->name }}"
                        class="w-full h-full object-cover">
                </div>
            </div>

            <h2 class="mt-6 text-2xl font-black text-slate-900 leading-tight">{{ $user->name }}</h2>
            <div class="flex items-center gap-2 mt-1">
                <span
                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $user->role ?? 'User' }}</span>
                @if(isset($user->verified) && $user->verified)
                    <div class="flex items-center gap-1 bg-sky-50 text-sky-600 px-2 py-0.5 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3 h-3">
                            <path fill-rule="evenodd"
                                d="M12.516 2.17a.75.75 0 0 0-1.032 0 11.209 11.209 0 0 1-7.877 3.08.75.75 0 0 0-.722.515A12.74 12.74 0 0 0 2.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.75.75 0 0 0 .374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 0 0-.722-.516l-.865.232a.75.75 0 0 1-.9.502c-1.258-.337-2.454-.863-3.64-1.574a.75.75 0 0 0-.75 0 11.517 11.517 0 0 1-1.652.846Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="text-[8px] font-black uppercase">Verified</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-8 space-y-4">
        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest ml-2 mb-4">Pengaturan Akun</h3>
        <button
            class="w-full bg-white rounded-[2rem] border border-slate-50 p-5 flex items-center justify-between shadow-lg shadow-slate-100/50 group active:scale-95 transition-all">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-500 group-hover:bg-emerald-50 group-hover:text-emerald-600 transition-colors duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <span class="text-sm font-black text-slate-800 tracking-tight">Data Diri</span>
                    <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Ubah alamat & no hp</p>
                </div>
            </div>
        </button>

        @if(isset($user->role) && $user->role === 'seller')
            <button
                class="w-full bg-white rounded-[2rem] border border-slate-50 p-5 flex items-center justify-between shadow-lg shadow-slate-100/50 group active:scale-95 transition-all">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-sm font-black text-slate-800 tracking-tight">Toko Saya</span>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Kelola dagangan & jasa</p>
                    </div>
                </div>
            </button>
        @endif

        <a href="/logout"
            class="w-full bg-rose-50 rounded-[2rem] border border-rose-100/50 p-5 flex items-center justify-center shadow-lg shadow-rose-100/30 active:scale-95 transition-all mt-10">
            <span class="text-xs font-black text-rose-600 uppercase tracking-[0.2em]">Keluar Aplikasi</span>
        </a>
    </div>
</div>