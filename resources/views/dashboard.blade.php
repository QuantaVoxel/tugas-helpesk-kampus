@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $ticketsIndexUrl = \Illuminate\Support\Facades\Route::has('tickets.index') ? route('tickets.index') : url('/tickets');
        $ticketsCreateUrl = \Illuminate\Support\Facades\Route::has('tickets.create') ? route('tickets.create') : url('/tickets/create');
        $firstName = \Illuminate\Support\Str::before(auth()->user()?->name ?? 'Petugas', ' ');
        $completionRate = (int) ($metrics['completion_rate'] ?? 0);
    @endphp

    {{-- Welcome Banner --}}
    <section class="mb-6 flex flex-col justify-between gap-4 md:flex-row md:items-center" aria-label="Ringkasan layanan">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#1652e8]">
                RINGKASAN LAYANAN
            </p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[28px]">
                Selamat datang, {{ $firstName }}
            </h2>
            <p class="mt-1 text-[13.5px] text-slate-500">
                Pantau kondisi tiket dan pekerjaan yang perlu diprioritaskan hari ini.
            </p>
        </div>

        <div class="flex shrink-0 flex-wrap items-center gap-3">
            <a
                href="{{ $ticketsIndexUrl }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-semibold text-slate-800 shadow-xs transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
            >
                Lihat Semua Tiket
            </a>
            <a
                href="{{ $ticketsCreateUrl }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#1652e8] px-4 py-2.5 text-[13px] font-semibold text-white shadow-[0_8px_18px_-6px_rgba(22,82,232,0.55)] transition hover:bg-[#1244c4] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Buat Tiket</span>
            </a>
        </div>
    </section>

    {{-- KPI Cards --}}
    <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik tiket utama">
        {{-- 1. Total tiket --}}
        <article class="relative overflow-hidden rounded-[20px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.08)]">
            <div class="pointer-events-none absolute -right-7 -bottom-7 h-24 w-24 rounded-full bg-blue-50/90" aria-hidden="true"></div>
            <div class="relative flex items-start justify-between gap-3">
                <p class="text-[13px] font-medium text-slate-500">Total tiket</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <rect x="4" y="4" width="16" height="16" rx="2.5" />
                        <path stroke-linecap="round" d="M8 9h8M8 12.5h8M8 16h5" />
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-3xl font-extrabold tracking-tight text-slate-900">
                {{ $metrics['total'] ?? 0 }}
            </p>
            <p class="relative mt-2 text-xs text-slate-500">
                Seluruh laporan yang tercatat
            </p>
        </article>

        {{-- 2. Perlu ditangani --}}
        <article class="relative overflow-hidden rounded-[20px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.08)]">
            <div class="pointer-events-none absolute -right-7 -bottom-7 h-24 w-24 rounded-full bg-amber-50/90" aria-hidden="true"></div>
            <div class="relative flex items-start justify-between gap-3">
                <p class="text-[13px] font-medium text-slate-500">Perlu ditangani</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600" aria-hidden="true">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5v5.5m0 3.5h.01" />
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-3xl font-extrabold tracking-tight text-slate-900">
                {{ $metrics['needs_action'] ?? 0 }}
            </p>
            <p class="relative mt-2 text-xs text-slate-500">
                {{ $metrics['new_count'] ?? 0 }} baru &middot; {{ $metrics['in_progress_count'] ?? 0 }} sedang diproses
            </p>
        </article>

        {{-- 3. Tiket selesai --}}
        <article class="relative overflow-hidden rounded-[20px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.08)]">
            <div class="pointer-events-none absolute -right-7 -bottom-7 h-24 w-24 rounded-full bg-emerald-50/90" aria-hidden="true"></div>
            <div class="relative flex items-start justify-between gap-3">
                <p class="text-[13px] font-medium text-slate-500">Tiket selesai</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600" aria-hidden="true">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-3xl font-extrabold tracking-tight text-slate-900">
                {{ $metrics['resolved_count'] ?? 0 }}
            </p>
            <p class="relative mt-2 text-xs text-slate-500">
                Tingkat penyelesaian {{ $completionRate }}%
            </p>
        </article>

        {{-- 4. Butuh perhatian --}}
        <article class="relative overflow-hidden rounded-[20px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.08)]">
            <div class="pointer-events-none absolute -right-7 -bottom-7 h-24 w-24 rounded-full bg-rose-50/90" aria-hidden="true"></div>
            <div class="relative flex items-start justify-between gap-3">
                <p class="text-[13px] font-medium text-slate-500">Butuh perhatian</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600" aria-hidden="true">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l2.5-5 4 10 2.5-5H21" />
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-3xl font-extrabold tracking-tight text-slate-900">
                {{ $metrics['needs_attention'] ?? 0 }}
            </p>
            <p class="relative mt-2 text-xs text-slate-500">
                {{ $metrics['high_priority_count'] ?? 0 }} prioritas tinggi &middot; {{ $metrics['overdue_count'] ?? 0 }} terlambat
            </p>
        </article>
    </section>

    {{-- Lower 2-Column Workspace Grid --}}
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">
        {{-- Left (2/3): Tiket terbaru --}}
        <section class="rounded-[22px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)] sm:p-6 xl:col-span-8" aria-labelledby="recent-tickets-heading">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <h3 id="recent-tickets-heading" class="text-lg font-bold tracking-tight text-slate-900">
                        Tiket terbaru
                    </h3>
                    <p class="mt-0.5 text-[13px] text-slate-500">
                        Enam laporan yang terakhir masuk
                    </p>
                </div>

                <a
                    href="{{ $ticketsIndexUrl }}"
                    class="inline-flex shrink-0 items-center gap-1 rounded-lg px-2 py-1 text-[13px] font-semibold text-[#1652e8] transition hover:bg-blue-50 hover:text-[#1244c4] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                >
                    <span>Tampilkan semua</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @if ($recentTickets->isEmpty())
                <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-12 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="4" width="16" height="16" rx="3" />
                            <path stroke-linecap="round" d="M8 9h8M8 13h5" />
                        </svg>
                    </span>
                    <h4 class="mt-4 text-sm font-bold text-slate-900">Belum ada tiket yang tercatat</h4>
                    <p class="mt-1 max-w-sm text-xs leading-relaxed text-slate-500">
                        Laporan kendala teknologi yang baru masuk akan tampil secara otomatis di ringkasan ini.
                    </p>
                    <a
                        href="{{ $ticketsCreateUrl }}"
                        class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#1652e8] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#1244c4]"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Buat Tiket</span>
                    </a>
                </div>
            @else
                <div class="overflow-x-auto rounded-2xl border border-slate-100">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80">
                                <th scope="col" class="py-3 pl-4 pr-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Tiket
                                </th>
                                <th scope="col" class="whitespace-nowrap px-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Kategori
                                </th>
                                <th scope="col" class="whitespace-nowrap px-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Status
                                </th>
                                <th scope="col" class="whitespace-nowrap py-3 pl-3 pr-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Prioritas
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($recentTickets as $ticket)
                                @php
                                    $ticketShowUrl = \Illuminate\Support\Facades\Route::has('tickets.show')
                                        ? route('tickets.show', $ticket)
                                        : url('/tickets/' . $ticket->id);
                                @endphp
                                <tr class="transition-colors hover:bg-slate-50/70">
                                    <td class="min-w-[200px] py-3.5 pl-4 pr-3 align-middle">
                                        <a
                                            href="{{ $ticketShowUrl }}"
                                            class="line-clamp-1 text-[13.5px] font-semibold text-slate-900 transition hover:text-[#1652e8] focus:outline-none focus-visible:underline"
                                        >
                                            {{ $ticket->title }}
                                        </a>
                                        <p class="mt-0.5 text-[11.5px] font-medium text-slate-400">
                                            {{ $ticket->code }}
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 align-middle text-[13px] text-slate-600">
                                        {{ $ticket->category?->name ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 align-middle">
                                        <x-status-badge :status="$ticket->status" />
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-4 align-middle">
                                        <x-priority-badge :priority="$ticket->priority" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Right (1/3): Distribusi status --}}
        <section class="rounded-[22px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)] sm:p-6 xl:col-span-4" aria-labelledby="status-distribution-heading">
            <div>
                <h3 id="status-distribution-heading" class="text-lg font-bold tracking-tight text-slate-900">
                    Distribusi status
                </h3>
                <p class="mt-0.5 text-[13px] text-slate-500">
                    Komposisi seluruh tiket
                </p>
            </div>

            <div class="mt-5 space-y-4">
                @foreach ($statusDistribution as $item)
                    @php
                        $pct = min(100, max(0, (int) ($item['percentage'] ?? 0)));
                        $barColor = $item['bar'] ?? 'bg-blue-600';
                    @endphp
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2 text-[13px]">
                            <span class="font-semibold text-slate-800">{{ $item['label'] }}</span>
                            <span class="text-xs text-slate-500">
                                {{ $item['count'] }} tiket &middot; {{ $pct }}%
                            </span>
                        </div>
                        <div
                            class="h-2 w-full overflow-hidden rounded-full bg-slate-100"
                            role="progressbar"
                            aria-label="{{ $item['label'] }}"
                            aria-valuenow="{{ $pct }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                        >
                            <div
                                class="h-full rounded-full transition-all duration-300 {{ $barColor }}"
                                style="width: {{ $pct }}%;"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Bottom Completion Rate Highlight Card --}}
            <div class="mt-6 rounded-2xl bg-gradient-to-br from-[#0e3986] via-[#134ec4] to-[#195fe8] p-5 text-white shadow-[0_14px_28px_-12px_rgba(22,82,232,0.6)]">
                <p class="text-3xl font-extrabold tracking-tight">{{ $completionRate }}%</p>
                <p class="mt-1 text-xs font-medium text-blue-100/90">
                    Tingkat penyelesaian keseluruhan
                </p>
            </div>
        </section>
    </div>
@endsection
