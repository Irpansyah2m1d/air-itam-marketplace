<div class="px-4 mt-6 relative">
    <div class="relative group">
        <div
            class="absolute inset-y-0 left-0 flex items-center pl-5 pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
        </div>
        <input type="text" wire:model.live.debounce.500ms="search"
            class="block w-full h-16 pl-14 pr-6 text-sm font-black text-slate-900 bg-slate-50 border-none rounded-[2rem] ring-4 ring-transparent focus:ring-emerald-500/5 focus:bg-white focus:shadow-2xl transition-all placeholder:text-slate-400 placeholder:font-bold"
            placeholder="Mau cari apa di Air Itam hari ini?">

        <div wire:loading wire:target="search" class="absolute inset-y-0 right-5 flex items-center">
            <svg class="animate-spin h-5 w-5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
        </div>
    </div>

    @if(strlen($search) >= 3)
        <div
            class="absolute left-4 right-4 mt-4 bg-white/95 backdrop-blur-xl rounded-[2.5rem] z-50 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.15)] border border-slate-50 overflow-hidden ring-1 ring-slate-100">
            <div class="p-4 border-b border-slate-50 bg-slate-50/50">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Ditemukan
                    {{ count($results) }} Hasil</span>
            </div>

            <div class="max-h-[60vh] overflow-y-auto">
                @forelse($results as $item)
                    <a href="#"
                        class="flex items-center gap-4 p-4 hover:bg-emerald-50/50 transition-colors border-b border-slate-50 last:border-0">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 shrink-0 overflow-hidden">
                            <img src="https://via.placeholder.com/100" class="object-cover w-full h-full">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h5 class="text-sm font-black text-slate-900 truncate">{{ $item->title }}</h5>
                            <p class="text-[11px] font-bold text-slate-400 mt-0.5">{{ $item->category->name ?? 'Kategori' }} •
                                Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-4 h-4 text-slate-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                @empty
                    <div class="p-12 flex flex-col items-center justify-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </div>
                        <p class="text-xs font-black text-slate-400">Ups! Pencarian tidak ditemukan</p>
                        <button wire:click="$set('search', '')"
                            class="mt-4 text-[10px] font-black text-emerald-600 uppercase tracking-widest px-4 py-2 border border-emerald-100 rounded-full">Reset</button>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
</div>