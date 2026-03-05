<div class="px-4 pb-20">
    <!-- Search Bar (Reused) -->
    <livewire:listing-search />

    <!-- Tabs Categories -->
    <div class="mt-8">
        <div class="flex items-center gap-3 overflow-x-auto no-scrollbar pb-2">
            <button wire:click="$set('activeTab', 'semua')"
                class="whitespace-nowrap px-6 py-2.5 rounded-2xl text-xs font-black transition-all {{ $activeTab === 'semua' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/30' : 'bg-slate-50 text-slate-400 border border-slate-100' }}">
                Semua
            </button>
            @foreach($categories as $category)
                <button wire:click="$set('activeTab', '{{ $category->slug }}')"
                    class="whitespace-nowrap px-6 py-2.5 rounded-2xl text-xs font-black transition-all {{ $activeTab === $category->slug ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/30' : 'bg-slate-50 text-slate-400 border border-slate-100' }}">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Listings Grid -->
    <div class="mt-8 grid grid-cols-1 gap-6">
        @forelse($listings as $listing)
            <div class="bg-white rounded-[2rem] border border-slate-50 p-4 shadow-xl shadow-slate-100/50">
                <div class="flex gap-4">
                    <div class="w-24 h-24 rounded-2xl bg-slate-100 overflow-hidden shrink-0">
                        <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=1974&auto=format&fit=crop"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span
                                class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">{{ $listing->category->name }}</span>
                            @if($listing->is_verified)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-4 h-4 text-sky-500">
                                    <path fill-rule="evenodd"
                                        d="M12.516 2.17a.75.75 0 0 0-1.032 0 11.209 11.209 0 0 1-7.877 3.08.75.75 0 0 0-.722.515A12.74 12.74 0 0 0 2.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.75.75 0 0 0 .374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 0 0-.722-.516l-.865.232a.75.75 0 0 1-.9.502c-1.258-.337-2.454-.863-3.64-1.574a.75.75 0 0 0-.75 0 11.517 11.517 0 0 1-1.652.846Z"
                                        clip-rule="evenodd" />
                                </svg>
                            @endif
                        </div>
                        <h4 class="mt-1 text-sm font-black text-slate-900 truncate">{{ $listing->title }}</h4>
                        <p class="mt-1 text-xs text-slate-400 font-bold">Rp
                            {{ number_format($listing->price, 0, ',', '.') }}</p>
                        <div class="mt-3 flex gap-2">
                            <a href="https://wa.me/{{ $listing->phone_whatsapp }}?text=Halo, saya tertarik dengan {{ $listing->title }}"
                                class="flex-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest py-2 rounded-xl text-center">
                                WhatsApp
                            </a>
                            <a href="#"
                                class="flex-1 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest py-2 rounded-xl text-center">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-20 text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-10 h-10 text-slate-300">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m20.25 7.5-.625 10.125a3.375 3.375 0 0 1-3.375 3.375H7.75a3.375 3.375 0 0 1-3.375-3.375L3.75 7.5m16.5 0-1.125-4.5a2.25 2.25 0 0 0-2.184-1.507H7.059a2.25 2.25 0 0 0-2.183 1.507L3.75 7.5m16.5 0h-16.5" />
                    </svg>
                </div>
                <h5 class="text-sm font-black text-slate-800">Lapak Kosong</h5>
                <p class="text-xs text-slate-400 font-medium mt-1 uppercase tracking-wider">Belum ada barang di kategori ini
                </p>
            </div>
        @endforelse
    </div>
</div>