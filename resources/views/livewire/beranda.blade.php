<div>
    <livewire:listing-search />
    <!-- App Header Simulation (Already in Layout but can be customized here) -->

    <!-- Hero Slider -->
    <div class="px-4 mt-6">
        <div class="relative overflow-hidden rounded-[2.5rem] h-64 bg-slate-900 shadow-2xl group">
            <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070&auto=format&fit=crop"
                class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-110 transition-transform duration-1000"
                alt="Wisata">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <div class="flex items-center gap-2 mb-3">
                    <span
                        class="px-3 py-1 rounded-full bg-emerald-500 text-[10px] font-extrabold text-white uppercase tracking-wider shadow-lg shadow-emerald-500/30">Wisata
                        Baru</span>
                    <div class="flex -space-x-2">
                        <div class="w-6 h-6 rounded-full border-2 border-slate-900 bg-slate-200"></div>
                        <div
                            class="w-6 h-6 rounded-full border-2 border-slate-900 bg-slate-400 text-[8px] flex items-center justify-center font-bold text-white">
                            +12</div>
                    </div>
                </div>
                <h2 class="text-2xl font-black text-white leading-tight">Hutan Pinus Merindu <br> Sejuknya Tak Terlupa
                </h2>
                <div class="flex items-center gap-4 mt-5">
                    <button
                        class="flex items-center gap-2 px-6 py-2.5 rounded-2xl bg-white text-slate-900 text-xs font-black shadow-xl active:scale-95 transition-all">
                        Ambil Tiket
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </button>
                    <div class="flex gap-1.5">
                        <div class="w-6 h-1 bg-white rounded-full"></div>
                        <div class="w-1.5 h-1 bg-white/30 rounded-full"></div>
                        <div class="w-1.5 h-1 bg-white/30 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Grid -->
    <div class="px-4 mt-10">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-black text-slate-900">Eksplorasi Desa</h3>
            <button class="text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg">Semua</button>
        </div>
        <div class="grid grid-cols-4 gap-4">
            <a href="#" class="flex flex-col items-center group">
                <div
                    class="w-16 h-16 mb-2 rounded-[1.5rem] bg-orange-50 flex items-center justify-center text-orange-600 border border-orange-100 shadow-sm group-active:scale-90 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </div>
                <span class="text-[10px] font-bold text-slate-800 uppercase tracking-tighter">Wisata</span>
            </a>
            <a href="#" class="flex flex-col items-center group">
                <div
                    class="w-16 h-16 mb-2 rounded-[1.5rem] bg-rose-50 flex items-center justify-center text-rose-600 border border-rose-100 shadow-sm group-active:scale-90 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                    </svg>
                </div>
                <span class="text-[10px] font-bold text-slate-800 uppercase tracking-tighter">Kuliner</span>
            </a>
            <a href="#" class="flex flex-col items-center group">
                <div
                    class="w-16 h-16 mb-2 rounded-[1.5rem] bg-indigo-50 flex items-center justify-center text-indigo-600 border border-indigo-100 shadow-sm group-active:scale-90 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.42 15.17 17.25 21A2.673 2.673 0 0 1 13.5 21L6.75 14.25a2.673 2.673 0 0 1 0-3.75l6.75-6.75a2.673 2.673 0 0 1 3.75 0l6.75 6.75a2.673 2.673 0 0 1 0 3.75l-5.83 5.83" />
                    </svg>
                </div>
                <span class="text-[10px] font-bold text-slate-800 uppercase tracking-tighter">Jasa</span>
            </a>
            <a href="#" class="flex flex-col items-center group">
                <div
                    class="w-16 h-16 mb-2 rounded-[1.5rem] bg-emerald-50 flex items-center justify-center text-emerald-600 border border-emerald-100 shadow-sm group-active:scale-90 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                    </svg>
                </div>
                <span class="text-[10px] font-bold text-slate-800 uppercase tracking-tighter">Info</span>
            </a>
        </div>
    </div>

    <!-- Featured Listings Segment -->
    <div class="px-4 mt-12 mb-20">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-xl font-black text-slate-900 leading-none">Rekomendasi <span
                    class="text-emerald-600">Terbaik</span></h3>
            <div class="flex items-center gap-1">
                <button class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4 text-slate-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <button class="w-8 h-8 rounded-full bg-slate-900 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8">
            <!-- Card Premium 1 -->
            <div
                class="group relative bg-white border border-slate-100 rounded-[2.5rem] p-4 shadow-2xl shadow-slate-100/50 hover:shadow-emerald-500/5 transition-all duration-500">
                <div class="relative h-60 overflow-hidden rounded-[2rem] bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1621510456681-23a016bb6199?q=80&w=2070&auto=format&fit=crop"
                        class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-700"
                        alt="Produk">
                    <div class="absolute top-4 left-4 flex items-center gap-2">
                        <div class="px-3 py-1.5 bg-white/95 backdrop-blur-md rounded-full shadow-sm">
                            <span
                                class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Premium</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 px-2">
                    <div class="flex items-center justify-between">
                        <span
                            class="text-[11px] font-bold text-slate-400 flex items-center gap-1.5 uppercase tracking-wider">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-3 h-3 text-emerald-500">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            Penjual Terverifikasi
                        </span>
                        <div class="flex items-center gap-1 text-orange-400">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-3.5 h-3.5">
                                <path fill-rule="evenodd"
                                    d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-xs font-black text-slate-900">4.8</span>
                        </div>
                    </div>

                    <h4 class="mt-3 text-xl font-black text-slate-900 leading-tight">Madu Hutan Asli Sialang</h4>
                    <p class="mt-2 text-sm text-slate-500 font-medium line-clamp-2">Madu asli dari pedalaman hutan Air
                        Itam, dipanen tradisional dengan kualitas grade A...</p>

                    <div class="mt-8 flex items-end justify-between border-t border-slate-50 pt-6">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Harga
                                Mulai</span>
                            <span class="text-2xl font-black text-emerald-700">Rp 85.000</span>
                        </div>
                        <a href="https://wa.me/628123456789?text=Halo, saya tertarik dengan Madu Hutan Asli Sialang"
                            target="_blank"
                            class="flex items-center gap-3 px-8 py-4 bg-[#25D366] text-white rounded-[1.5rem] shadow-xl shadow-emerald-500/30 active:scale-95 transition-all text-sm font-black ring-4 ring-emerald-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                viewBox="0 0 16 16">
                                <path
                                    d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
                            </svg>
                            Hubungi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card Premium 2 -->
            <div
                class="group relative bg-white border border-slate-100 rounded-[2.5rem] p-4 shadow-2xl shadow-slate-100/50 hover:shadow-orange-500/5 transition-all duration-500">
                <div class="relative h-60 overflow-hidden rounded-[2rem] bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=2069&auto=format&fit=crop"
                        class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-700"
                        alt="Kuliner">
                    <div class="absolute top-4 left-4 flex items-center gap-2">
                        <div class="px-3 py-1.5 bg-white/95 backdrop-blur-md rounded-full shadow-sm">
                            <span class="text-[10px] font-black text-rose-600 uppercase tracking-widest">Favorit</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 px-2">
                    <div class="flex items-center justify-between">
                        <span
                            class="text-[11px] font-bold text-slate-400 flex items-center gap-1.5 uppercase tracking-wider">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-3 h-3 text-rose-500">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.048 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                            </svg>
                            Hot Promo Hari Ini
                        </span>
                        <div class="flex items-center gap-1 text-orange-400">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-3.5 h-3.5">
                                <path fill-rule="evenodd"
                                    d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-xs font-black text-slate-900">4.9</span>
                        </div>
                    </div>

                    <h4 class="mt-3 text-xl font-black text-slate-900 leading-tight">Steak Ikan Gabus Panggang</h4>
                    <p class="mt-2 text-sm text-slate-500 font-medium line-clamp-2">Olahan ikan gabus segar khas sungai
                        Air Itam dengan bumbu rempah pilihan yang meresap...</p>

                    <div class="mt-8 flex items-end justify-between border-t border-slate-50 pt-6">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Harga
                                Mulai</span>
                            <span class="text-2xl font-black text-rose-600">Rp 45.000</span>
                        </div>
                        <a href="https://wa.me/628123456789?text=Halo, saya tertarik dengan Steak Ikan Gabus"
                            target="_blank"
                            class="flex items-center gap-3 px-8 py-4 bg-[#25D366] text-white rounded-[1.5rem] shadow-xl shadow-emerald-500/30 active:scale-95 transition-all text-sm font-black ring-4 ring-emerald-50">
                            Pesan WA
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>