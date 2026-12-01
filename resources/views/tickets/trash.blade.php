@extends('layouts.app')

@section('title', 'Tempat Sampah')
@section('page-title', 'Tempat Sampah')

@section('content')
    {{-- Header --}}
    <section class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center" aria-label="Header tempat sampah">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#1652e8]">
                ARSIP TERHAPUS
            </p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[28px]">
                Tempat Sampah
            </h2>
            <p class="mt-1 text-[13.5px] text-slate-500">
                Pulihkan tiket atau hapus permanen jika benar-benar tidak diperlukan.
            </p>
        </div>

        <a
            href="{{ route('tickets.index') }}"
            class="inline-flex shrink-0 items-center justify-center gap-1.5 self-start rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-semibold text-slate-800 shadow-xs transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 sm:self-auto"
        >
            <span aria-hidden="true">&larr;</span>
            <span>Semua Tiket</span>
        </a>
    </section>

    {{-- Trash Table Card --}}
    <section class="rounded-[22px] border border-slate-200/75 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)] sm:p-6" aria-label="Daftar tiket terhapus">
        @if ($tickets->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-12 text-center">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 7h15M9.5 7V5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v2m-8 0 .8 11.5A1.5 1.5 0 0 0 8.8 20h6.4a1.5 1.5 0 0 0 1.5-1.5L17.5 7" />
                        <path stroke-linecap="round" d="M10 11v5M14 11v5" />
                    </svg>
                </span>
                <h3 class="mt-4 text-sm font-bold text-slate-900">Tempat sampah kosong</h3>
                <p class="mt-1 max-w-md text-xs leading-relaxed text-slate-500">
                    Tidak ada tiket yang berada di tempat sampah saat ini. Tiket yang dihapus sementara akan tampil di sini.
                </p>
                <a
                    href="{{ route('tickets.index') }}"
                    class="mt-4 inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>Semua Tiket</span>
                </a>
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
                                Dihapus
                            </th>
                            <th scope="col" class="whitespace-nowrap py-3 pl-3 pr-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($tickets as $ticket)
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 align-middle">
                                    <span class="text-xs font-bold tracking-wide text-[#1652e8]">
                                        {{ $ticket->code }}
                                    </span>
                                </td>

                                <td class="min-w-[220px] px-3 py-4 align-middle">
                                    <p class="text-[13.5px] font-semibold text-slate-900">
                                        {{ $ticket->title }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $ticket->category?->name ?? '-' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 align-middle text-[13px] text-slate-700">
                                    {{ $ticket->reporter_name }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 align-middle text-xs text-slate-600">
                                    {{ $ticket->deleted_at?->format('d M Y, H:i') ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap py-4 pl-3 pr-4 align-middle">
                                    <div class="flex items-center gap-2">
                                        <form
                                            method="POST"
                                            action="{{ route('tickets.restore', $ticket) }}"
                                            data-loading-submit="Memulihkan..."
                                            class="inline"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                data-submit-button
                                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 disabled:cursor-not-allowed disabled:opacity-60"
                                            >
                                                Pulihkan
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('tickets.force-destroy', $ticket) }}"
                                            data-confirm="Tiket {{ $ticket->code }} beserta seluruh riwayat aktivitasnya akan dihapus secara permanen dan tidak dapat dikembalikan."
                                            data-confirm-title="Hapus Tiket Permanen?"
                                            data-confirm-button="Ya, Hapus Permanen"
                                            data-confirm-variant="danger"
                                            data-loading-submit="Menghapus..."
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"
                                            >
                                                Hapus Permanen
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
