@extends('layouts.app')

@section('title', 'Semua Tiket')
@section('page-title', 'Manajemen Tiket')

@section('content')
    @php
        $hasActiveFilters = filled($filters['search'] ?? '')
            || filled($filters['status'] ?? '')
            || filled($filters['priority'] ?? '')
            || filled($filters['category'] ?? '');
    @endphp

    {{-- Header --}}
    <section class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center" aria-label="Header manajemen tiket">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[28px]">
                Semua Tiket
            </h2>
            <p class="mt-1 text-[13.5px] text-slate-500">
                Cari, saring, dan kelola laporan layanan TI kampus.
            </p>
        </div>

        <div class="flex shrink-0 flex-wrap items-center gap-3">
            <a
                href="{{ route('tickets.trash') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-semibold text-slate-800 shadow-xs transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
            >
                <span>Tempat Sampah</span>
                @if (($trashCount ?? 0) > 0)
                    <span class="inline-flex items-center justify-center rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-700">
                        {{ $trashCount }}
                    </span>
                @endif
            </a>

            <a
                href="{{ route('tickets.create') }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#1652e8] px-4 py-2.5 text-[13px] font-semibold text-white shadow-[0_8px_18px_-6px_rgba(22,82,232,0.55)] transition hover:bg-[#1244c4] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Tiket Baru</span>
            </a>
        </div>
    </section>

    {{-- Filter & Search Bar --}}
    <section class="mb-6 rounded-[20px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.08)]" aria-label="Filter daftar tiket">
        <form method="GET" action="{{ route('tickets.index') }}" class="flex flex-col gap-3 xl:flex-row xl:items-end">
            <div class="min-w-0 flex-1 xl:flex-[1.5]">
                <label for="filter-search" class="mb-1.5 block text-xs font-semibold text-slate-700">
                    Pencarian
                </label>
                <input
                    id="filter-search"
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Kode, judul, pelapor, atau lokasi..."
                    class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-[13.5px] text-slate-900 placeholder:text-slate-400 transition focus:border-[#2563eb] focus:outline-none focus:ring-4 focus:ring-blue-500/15"
                >
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:flex xl:flex-[2.4] xl:items-end">
                <div class="min-w-0 flex-1">
                    <label for="filter-status" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Status
                    </label>
                    <select
                        id="filter-status"
                        name="status"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-[13.5px] text-slate-800 transition focus:border-[#2563eb] focus:outline-none focus:ring-4 focus:ring-blue-500/15"
                    >
                        <option value="">Semua</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 flex-1">
                    <label for="filter-priority" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Prioritas
                    </label>
                    <select
                        id="filter-priority"
                        name="priority"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-[13.5px] text-slate-800 transition focus:border-[#2563eb] focus:outline-none focus:ring-4 focus:ring-blue-500/15"
                    >
                        <option value="">Semua</option>
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority->value }}" @selected(($filters['priority'] ?? '') === $priority->value)>
                                {{ $priority->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 flex-1">
                    <label for="filter-category" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Kategori
                    </label>
                    <select
                        id="filter-category"
                        name="category"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-[13.5px] text-slate-800 transition focus:border-[#2563eb] focus:outline-none focus:ring-4 focus:ring-blue-500/15"
                    >
                        <option value="">Semua</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 flex-1">
                    <label for="filter-sort" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Urutkan
                    </label>
                    <select
                        id="filter-sort"
                        name="sort"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-[13.5px] text-slate-800 transition focus:border-[#2563eb] focus:outline-none focus:ring-4 focus:ring-blue-500/15"
                    >
                        <option value="terbaru" @selected(($filters['sort'] ?? 'terbaru') === 'terbaru')>Terbaru</option>
                        <option value="terlama" @selected(($filters['sort'] ?? '') === 'terlama')>Terlama</option>
                        <option value="prioritas_tertinggi" @selected(($filters['sort'] ?? '') === 'prioritas_tertinggi')>Prioritas Tertinggi</option>
                        <option value="target_terdekat" @selected(($filters['sort'] ?? '') === 'target_terdekat')>Target Terdekat</option>
                    </select>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2 pt-1 xl:pt-0">
                <a
                    href="{{ route('tickets.index') }}"
                    class="inline-flex flex-1 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 xl:flex-none"
                >
                    Reset
                </a>
                <button
                    type="submit"
                    class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-xl bg-[#1652e8] px-5 py-2.5 text-[13px] font-semibold text-white shadow-[0_6px_16px_-6px_rgba(22,82,232,0.55)] transition hover:bg-[#1244c4] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 xl:flex-none"
                >
                    Terapkan
                </button>
            </div>
        </form>
    </section>

    {{-- Tickets Table Card --}}
    <section class="rounded-[22px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)] sm:p-6" aria-labelledby="tickets-list-heading">
        <div class="mb-5">
            <h3 id="tickets-list-heading" class="text-lg font-bold tracking-tight text-slate-900">
                Daftar tiket
            </h3>
            <p class="mt-0.5 text-[13px] text-slate-500">
                Menampilkan {{ $tickets->firstItem() ?? 0 }}-{{ $tickets->lastItem() ?? 0 }} dari {{ $tickets->total() }} tiket
            </p>
        </div>

        @if ($tickets->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-12 text-center">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </span>

                @if ($hasActiveFilters)
                    <h4 class="mt-4 text-sm font-bold text-slate-900">Tidak ada tiket yang cocok</h4>
                    <p class="mt-1 max-w-md text-xs leading-relaxed text-slate-500">
                        Tidak ditemukan tiket sesuai kata kunci atau filter yang dipilih. Ubah kriteria pencarian atau reset filter.
                    </p>
                    <a
                        href="{{ route('tickets.index') }}"
                        class="mt-4 inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50"
                    >
                        Reset Filter
                    </a>
                @else
                    <h4 class="mt-4 text-sm font-bold text-slate-900">Belum ada tiket yang tercatat</h4>
                    <p class="mt-1 max-w-md text-xs leading-relaxed text-slate-500">
                        Buat tiket laporan pertama untuk mulai memantau dan menindaklanjuti kendala layanan TI kampus.
                    </p>
                    <a
                        href="{{ route('tickets.create') }}"
                        class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#1652e8] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#1244c4]"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Buat Tiket</span>
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/80">
                            <th scope="col" class="whitespace-nowrap py-3 pl-4 pr-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Kode
                            </th>
                            <th scope="col" class="px-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Masalah
                            </th>
                            <th scope="col" class="whitespace-nowrap px-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Pelapor
                            </th>
                            <th scope="col" class="whitespace-nowrap px-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Status
                            </th>
                            <th scope="col" class="whitespace-nowrap px-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Prioritas
                            </th>
                            <th scope="col" class="whitespace-nowrap px-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Target
                            </th>
                            <th scope="col" class="whitespace-nowrap py-3 pl-3 pr-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($tickets as $ticket)
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="whitespace-nowrap py-3.5 pl-4 pr-3 align-middle">
                                    <a
                                        href="{{ route('tickets.show', $ticket) }}"
                                        class="text-xs font-bold tracking-wide text-[#1652e8] hover:underline focus:outline-none focus-visible:underline"
                                    >
                                        {{ $ticket->code }}
                                    </a>
                                </td>

                                <td class="min-w-[220px] px-3 py-3.5 align-middle">
                                    <a
                                        href="{{ route('tickets.show', $ticket) }}"
                                        class="line-clamp-2 text-[13.5px] font-semibold text-slate-900 transition hover:text-[#1652e8] focus:outline-none focus-visible:underline"
                                    >
                                        {{ $ticket->title }}
                                    </a>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $ticket->category?->name ?? '-' }}@if (filled($ticket->location)) &middot; {{ $ticket->location }}@endif
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 align-middle text-[13px] text-slate-700">
                                    {{ $ticket->reporter_name }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 align-middle">
                                    <x-status-badge :status="$ticket->status" />
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 align-middle">
                                    <x-priority-badge :priority="$ticket->priority" />
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 align-middle text-xs">
                                    @if ($ticket->due_at)
                                        <span @class([
                                            'font-semibold text-rose-600' => $ticket->isOverdue(),
                                            'text-slate-600' => ! $ticket->isOverdue(),
                                        ])>
                                            {{ $ticket->due_at->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap py-3.5 pl-3 pr-4 align-middle">
                                    <div class="flex items-center gap-1.5">
                                        <a
                                            href="{{ route('tickets.show', $ticket) }}"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                                        >
                                            Detail
                                        </a>
                                        <a
                                            href="{{ route('tickets.edit', $ticket) }}"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                                        >
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('tickets.destroy', $ticket) }}"
                                            data-confirm="Tiket {{ $ticket->code }} akan dipindahkan ke Tempat Sampah dan masih dapat dipulihkan."
                                            data-confirm-title="Pindahkan ke Tempat Sampah?"
                                            data-confirm-button="Ya, Hapus"
                                            data-confirm-variant="danger"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($tickets->hasPages())
                <div class="mt-5">
                    {{ $tickets->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
