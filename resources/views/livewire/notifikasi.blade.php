<div class="px-4 py-8 pb-20">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-black text-slate-900 leading-none">Pusat <span class="text-emerald-600">Info</span>
        </h2>
        <button
            class="text-[10px] font-black text-slate-400 border border-slate-100 px-3 py-1.5 rounded-full uppercase tracking-widest bg-white shadow-sm ring-4 ring-slate-50 transition-all hover:bg-slate-50">Tandai
            Baca All</button>
    </div>

    <div class="space-y-6">
        @forelse($notifications as $notif)
            <div
                class="relative bg-white rounded-[2rem] border border-slate-50 p-5 shadow-2xl shadow-slate-200/50 transition-all hover:bg-slate-50/50 group">
                @if(!$notif['read'])
                    <div
                        class="absolute top-6 right-6 w-3 h-3 bg-rose-500 rounded-full border-2 border-white shadow-lg shadow-rose-500/30">
                    </div>
                @endif
                <div class="flex gap-4">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 
                            {{ $notif['type'] === 'order' ? 'bg-emerald-50 text-emerald-600' : '' }}
                            {{ $notif['type'] === 'info' ? 'bg-orange-50 text-orange-600' : '' }}
                            {{ $notif['type'] === 'jasa' ? 'bg-indigo-50 text-indigo-600' : '' }}
                            group-hover:scale-110 transition-transform duration-500">
                        @if($notif['type'] === 'order')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        @elseif($notif['type'] === 'info')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                            </svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-[13px] font-black text-slate-800 tracking-tight">{{ $notif['title'] }}</h3>
                            <span class="text-[9px] font-bold text-slate-400 uppercase">{{ $notif['time'] }}</span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium leading-relaxed">{{ $notif['message'] }}</p>
                        <button
                            class="mt-4 flex items-center gap-2 text-[10px] font-black text-emerald-600 uppercase tracking-widest px-4 py-2 bg-emerald-50/50 rounded-xl transition-all active:scale-95 group-hover:bg-emerald-100/50">
                            Lihat Detail
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                stroke="currentColor" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-20 text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-8 h-8 text-slate-300">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                </div>
                <h5 class="text-sm font-black text-slate-800 tracking-tighter uppercase">Belum ada info terbaru</h5>
            </div>
        @endforelse
    </div>
</div>