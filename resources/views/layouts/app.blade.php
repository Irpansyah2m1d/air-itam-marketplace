<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>{{ config('app.name', 'Portal Desa Air Itam') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        .active-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background-color: currentColor;
            margin-top: 2px;
        }
    </style>
</head>

<body class="h-full antialiased text-slate-900 bg-slate-100 overflow-x-hidden">
    <!-- Desktop Decorative Background Elements -->
    <div class="hidden lg:block fixed inset-0 z-[-1]">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-emerald-500/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-indigo-500/10 rounded-full blur-[120px]">
        </div>

        <!-- Desktop Sidebar Simulating Info -->
        <div class="absolute top-20 left-20 w-64 space-y-8">
            <div class="bg-white/50 backdrop-blur-xl p-8 rounded-[3rem] border border-white/50 shadow-2xl">
                <span class="text-xs font-black text-emerald-600 uppercase tracking-[0.2em] mb-4 block">Official
                    Portal</span>
                <h3 class="text-3xl font-black text-slate-900 leading-tight">Desa Digita <br>Air Itam</h3>
                <p class="mt-4 text-xs font-bold text-slate-400 leading-relaxed uppercase tracking-widest">Inovasi
                    pelayanan desa mandiri berbasis teknologi informasi.</p>
            </div>

            <div class="flex items-center gap-4 px-6 text-slate-400">
                <div class="w-10 h-1bg-slate-300 rounded-full"></div>
                <span class="text-[10px] font-black uppercase tracking-widest">v1.2.5 Stable Alpha</span>
            </div>
        </div>
    </div>

    <!-- Main Container Simulation Phone Area -->
    <div class="relative min-h-screen mx-auto max-w-md bg-white shadow-2xl lg:ring-1 lg:ring-slate-100 min-h-screen">
        <!-- App Header (Search & Logo) -->
        <header
            class="sticky top-0 z-40 bg-white/80 backdrop-blur-md px-4 py-3 flex items-center justify-between border-b border-slate-100">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                        <path fill-rule="evenodd"
                            d="M3 2.25a.75.75 0 0 1 .75.75v.54l1.838-.46a2.25 2.25 0 0 1 2.722 1.253l.666 1.664a2.25 2.25 0 0 1-.037 1.789L6.995 12l1.993 4.301a2.25 2.25 0 0 1-.037 1.79l-.666 1.663a2.25 2.25 0 0 1-2.722 1.254l-1.838-.46V21a.75.75 0 0 1-1.5 0V3a.75.75 0 0 1 .75-.75Zm4.362 5.33a.75.75 0 0 0-.112-.01c-.134.004-.265.04-.384.102l-1.25.65a.75.75 0 1 0 .684 1.334l1.25-.65c.101-.053.21-.082.32-.082q.055 0 .111.008l1.373.196a2.25 2.25 0 0 1 1.722 3.235l-.666 1.664a2.25 2.25 0 0 1-2.062 1.425H6.995a.75.75 0 0 0-.684.442l-1.25 2.695a.75.75 0 1 0 1.368.614l1.25-2.695c.101-.218.257-.4.453-.526L10.51 15c.135-.07.283-.106.435-.106q.145 0 .285.032l1.625.35c1.374.343 2.768-.423 3.125-1.797l.666-1.664a4.5 4.5 0 0 0-3.444-6.47l-1.373-.196a2.25 2.25 0 0 0-2.072 1.425l-.666 1.664a.75.75 0 1 1-1.393-.558l.666-1.664a3.75 3.75 0 0 1 3.453-2.374l1.373.196a6 6 0 0 1 4.593 8.627l-.666 1.664c-.475 1.833-2.334 2.855-4.167 2.397l-1.625-.35a3.75 3.75 0 0 0-2.87 0l-.493.106V9.458l.493-.106a3.75 3.75 0 0 0 2.87-.275l.666-1.664a.75.75 0 1 0-1.368-.614l-.666 1.664a2.25 2.25 0 0 1-1.722.165l-1.373-.196Z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-900 leading-tight">Air Itam</h1>
                    <p class="text-[10px] text-slate-500 font-medium uppercase tracking-wider">Portal Desa Digital</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="/profil" class="relative group">
                        <img src="{{ auth()->user()->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . auth()->user()->name }}"
                            class="w-8 h-8 rounded-full border-2 border-emerald-50 shadow-sm transition-transform group-active:scale-90">
                    </a>
                @else
                    <a href="/login"
                        class="text-[10px] font-black text-emerald-600 bg-emerald-50 px-4 py-2 rounded-xl uppercase tracking-widest active:scale-95 transition-all shadow-sm">Masuk</a>
                @endauth
            </div>
        </header>

        <!-- Main Content -->
        <main>
            {{ $slot }}
        </main>

        <!-- Bottom Navigation Bar -->
        <nav
            class="fixed bottom-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-xl border-t border-slate-100 px-2 pb-safe shadow-[0_-4px_20px_rgba(0,0,0,0.05)]">
            <div class="flex items-center justify-around h-20 max-w-md mx-auto">
                <a href="/"
                    class="flex flex-col items-center justify-center flex-1 transition-all duration-300 group {{ request()->is('/') ? 'text-emerald-600' : 'text-slate-400 hover:text-slate-600' }}">
                    <div
                        class="p-1 rounded-xl transition-all {{ request()->is('/') ? 'bg-emerald-50 scale-110' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="{{ request()->is('/') ? 'currentColor' : 'none' }}" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                    </div>
                    <span class="text-[11px] mt-1.5 font-semibold tracking-wide uppercase">Beranda</span>
                    @if(request()->is('/'))
                    <div class="active-dot transition-all"></div> @endif
                </a>

                <a href="/lapak"
                    class="flex flex-col items-center justify-center flex-1 transition-all duration-300 group {{ request()->is('lapak*') ? 'text-emerald-600' : 'text-slate-400 hover:text-slate-600' }}">
                    <div
                        class="p-1 rounded-xl transition-all {{ request()->is('lapak*') ? 'bg-emerald-50 scale-110' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="{{ request()->is('lapak*') ? 'currentColor' : 'none' }}" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                    <span class="text-[11px] mt-1.5 font-semibold tracking-wide uppercase">Lapak</span>
                    @if(request()->is('lapak*'))
                    <div class="active-dot transition-all"></div> @endif
                </a>

                <a href="/notifikasi"
                    class="flex flex-col items-center justify-center flex-1 transition-all duration-300 group {{ request()->is('notifikasi*') ? 'text-emerald-600' : 'text-slate-400 hover:text-slate-600' }}">
                    <div
                        class="p-1 rounded-xl transition-all {{ request()->is('notifikasi*') ? 'bg-emerald-50 scale-110' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="{{ request()->is('notifikasi*') ? 'currentColor' : 'none' }}" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" class="w-6 h-6 relative">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </div>
                    <span class="text-[11px] mt-1.5 font-semibold tracking-wide uppercase">Notif</span>
                    @if(request()->is('notifikasi*'))
                    <div class="active-dot transition-all"></div> @endif
                </a>

                <a href="/profil"
                    class="flex flex-col items-center justify-center flex-1 transition-all duration-300 group {{ request()->is('profil*') ? 'text-emerald-600' : 'text-slate-400 hover:text-slate-600' }}">
                    <div
                        class="p-1 rounded-xl transition-all {{ request()->is('profil*') ? 'bg-emerald-50 scale-110' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="{{ request()->is('profil*') ? 'currentColor' : 'none' }}" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <span class="text-[11px] mt-1.5 font-semibold tracking-wide uppercase">Profil</span>
                    @if(request()->is('profil*'))
                    <div class="active-dot transition-all"></div> @endif
                </a>
            </div>
        </nav>
    </div>
    @livewireScripts
</body>

</html>