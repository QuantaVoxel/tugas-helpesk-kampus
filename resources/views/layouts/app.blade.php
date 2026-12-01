<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Helpdesk Kampus</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#f4f7fb] text-slate-900 antialiased">
    @php
        $dashboardUrl = \Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/');
        $ticketsIndexUrl = \Illuminate\Support\Facades\Route::has('tickets.index') ? route('tickets.index') : url('/tickets');
        $ticketsCreateUrl = \Illuminate\Support\Facades\Route::has('tickets.create') ? route('tickets.create') : url('/tickets/create');
        $ticketsTrashUrl = \Illuminate\Support\Facades\Route::has('tickets.trash') ? route('tickets.trash') : url('/tickets/trash');
        $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');

        $isDashboardActive = request()->routeIs('dashboard');
        $isTicketsActive = request()->routeIs('tickets.index', 'tickets.show', 'tickets.edit');
        $isCreateActive = request()->routeIs('tickets.create');
        $isTrashActive = request()->routeIs('tickets.trash');

        $user = auth()->user();
        $userName = $user?->name ?? 'Petugas Helpdesk';
        $userRole = $user?->role_label ?? 'Petugas Helpdesk';
        $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
    @endphp

    <div class="flex min-h-screen">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            data-sidebar-backdrop
            class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-[1px] transition-opacity lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Dark Navy Sidebar --}}
        <aside
            id="app-sidebar"
            data-sidebar
            class="fixed inset-y-0 left-0 z-50 flex w-[260px] shrink-0 -translate-x-full flex-col justify-between bg-[#0b1b36] text-white transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            aria-label="Sidebar navigasi"
        >
            <div class="flex flex-col px-4 pt-6">
                {{-- Brand Lockup --}}
                <div class="flex items-center justify-between px-1.5">
                    <a href="{{ $dashboardUrl }}" class="flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 rounded-xl">
                        <span class="brand-mark-gradient flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-lg font-extrabold text-white">
                            H
                        </span>
                        <span class="flex flex-col">
                            <span class="text-[17px] font-bold leading-tight tracking-tight text-white">Helpdesk</span>
                            <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">KAMPUS DIGITAL</span>
                        </span>
                    </a>

                    <button
                        type="button"
                        data-sidebar-close
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 lg:hidden"
                        aria-label="Tutup menu navigasi"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Primary Navigation --}}
                <nav class="mt-8 space-y-1.5" aria-label="Menu utama">
                    <a
                        href="{{ $dashboardUrl }}"
                        @class([
                            'group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13.5px] font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400',
                            'sidebar-nav-active text-white font-semibold' => $isDashboardActive,
                            'text-slate-300 hover:bg-white/[0.06] hover:text-white' => ! $isDashboardActive,
                        ])
                        @if ($isDashboardActive) aria-current="page" @endif
                    >
                        <svg class="h-[18px] w-[18px] shrink-0 {{ $isDashboardActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 10.5 9-7 9 7v9.5a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a
                        href="{{ $ticketsIndexUrl }}"
                        @class([
                            'group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13.5px] font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400',
                            'sidebar-nav-active text-white font-semibold' => $isTicketsActive,
                            'text-slate-300 hover:bg-white/[0.06] hover:text-white' => ! $isTicketsActive,
                        ])
                        @if ($isTicketsActive) aria-current="page" @endif
                    >
                        <svg class="h-[18px] w-[18px] shrink-0 {{ $isTicketsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="16" rx="2.5" />
                            <path stroke-linecap="round" d="M8 9h8M8 12.5h8M8 16h5" />
                        </svg>
                        <span>Semua Tiket</span>
                    </a>

                    <a
                        href="{{ $ticketsCreateUrl }}"
                        @class([
                            'group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13.5px] font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400',
                            'sidebar-nav-active text-white font-semibold' => $isCreateActive,
                            'text-slate-300 hover:bg-white/[0.06] hover:text-white' => ! $isCreateActive,
                        ])
                        @if ($isCreateActive) aria-current="page" @endif
                    >
                        <svg class="h-[18px] w-[18px] shrink-0 {{ $isCreateActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Buat Tiket</span>
                    </a>

                    <a
                        href="{{ $ticketsTrashUrl }}"
                        @class([
                            'group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13.5px] font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400',
                            'sidebar-nav-active text-white font-semibold' => $isTrashActive,
                            'text-slate-300 hover:bg-white/[0.06] hover:text-white' => ! $isTrashActive,
                        ])
                        @if ($isTrashActive) aria-current="page" @endif
                    >
                        <svg class="h-[18px] w-[18px] shrink-0 {{ $isTrashActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 7h15M9.5 7V5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v2m-8 0 .8 11.5A1.5 1.5 0 0 0 8.8 20h6.4a1.5 1.5 0 0 0 1.5-1.5L17.5 7" />
                            <path stroke-linecap="round" d="M10 11v5M14 11v5" />
                        </svg>
                        <span>Tempat Sampah</span>
                    </a>
                </nav>
            </div>

            {{-- Bottom Service Info Card --}}
            <div class="p-4">
                <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-4">
                    <span class="mb-2.5 inline-block h-2.5 w-2.5 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.75)]" aria-hidden="true"></span>
                    <p class="text-[13px] font-semibold text-white">Pusat Layanan TI</p>
                    <p class="mt-0.5 text-[11px] text-slate-400">Senin-Jumat &middot; 08.00-16.00</p>
                </div>
            </div>
        </aside>

        {{-- Main Workspace Column --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Sticky Topbar --}}
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
                <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            data-sidebar-toggle
                            aria-controls="app-sidebar"
                            aria-expanded="false"
                            aria-label="Buka menu navigasi"
                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 lg:hidden"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#1652e8] sm:text-[11px]">
                                SISTEM LAYANAN TI
                            </p>
                            <h1 class="truncate text-lg font-bold tracking-tight text-slate-900 sm:text-[21px]">
                                @yield('page-title', 'Dashboard')
                            </h1>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-3 sm:gap-5">
                        <a
                            href="{{ $ticketsCreateUrl }}"
                            class="hidden items-center gap-1.5 rounded-xl bg-[#1652e8] px-4 py-2.5 text-[13px] font-semibold text-white shadow-[0_8px_18px_-6px_rgba(22,82,232,0.55)] transition hover:bg-[#1244c4] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 sm:inline-flex"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                            </svg>
                            <span>Tiket Baru</span>
                        </a>

                        @auth
                            <div class="hidden h-8 w-px bg-slate-200 sm:block" aria-hidden="true"></div>

                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#dce8ff] bg-[#eef4ff] text-sm font-bold text-[#1652e8]">
                                    {{ $userInitial }}
                                </div>

                                <div class="hidden text-left md:block">
                                    <p class="text-[13px] font-semibold leading-tight text-slate-900">{{ $userName }}</p>
                                    <p class="mt-0.5 text-[11px] leading-tight text-slate-500">{{ $userRole }}</p>
                                </div>

                                <form method="POST" action="{{ $logoutUrl }}" class="inline">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="cursor-pointer rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-500 transition hover:bg-slate-100 hover:text-rose-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                                    >
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        @endauth
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="mx-auto w-full max-w-[1360px]">
                    <x-flash-toast />
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <x-confirm-modal />
    @stack('scripts')
</body>
</html>
