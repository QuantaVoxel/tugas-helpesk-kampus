@extends('layouts.app')

@section('title', 'Buat Tiket')
@section('page-title', 'Buat Tiket')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">
                    Buat Tiket Baru
                </h2>
                <p class="mt-1 text-[13.5px] text-slate-500">
                    Catat laporan kendala TI dari mahasiswa, dosen, atau staf kampus.
                </p>
            </div>

            <a
                href="{{ route('tickets.index') }}"
                class="inline-flex items-center gap-1.5 self-start rounded-xl border border-slate-200 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50 sm:self-auto"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Semua Tiket</span>
            </a>
        </div>

        <section class="rounded-[22px] border border-slate-200/75 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)] sm:p-8">
            <form
                method="POST"
                action="{{ route('tickets.store') }}"
                data-loading-submit="Menyimpan..."
            >
                @csrf
                @include('tickets._form')
            </form>
        </section>
    </div>
@endsection
