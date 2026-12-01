@extends('layouts.app')

@section('title', 'Edit Tiket ' . $ticket->code)
@section('page-title', 'Edit Tiket')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">
                        Edit Tiket
                    </h2>
                    <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-bold tracking-wide text-[#1652e8]">
                        {{ $ticket->code }}
                    </span>
                </div>
                <p class="mt-1 text-[13.5px] text-slate-500">
                    Perbarui informasi, status, prioritas, atau penanggung jawab tiket.
                </p>
            </div>

            <a
                href="{{ route('tickets.show', $ticket) }}"
                class="inline-flex items-center gap-1.5 self-start rounded-xl border border-slate-200 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50 sm:self-auto"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Detail Tiket</span>
            </a>
        </div>

        <section class="rounded-[22px] border border-slate-200/75 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)] sm:p-8">
            <form
                method="POST"
                action="{{ route('tickets.update', $ticket) }}"
                data-loading-submit="Menyimpan..."
            >
                @csrf
                @method('PUT')
                @include('tickets._form', ['ticket' => $ticket])
            </form>
        </section>
    </div>
@endsection
