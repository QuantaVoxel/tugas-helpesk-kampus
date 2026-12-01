@extends('layouts.app')

@section('title', $ticket->code . ' - ' . $ticket->title)
@section('page-title', 'Detail Tiket')

@section('content')
    @php
        $errorBag = $errors ?? new \Illuminate\Support\ViewErrorBag;
        $isOverdue = $ticket->isOverdue();
        $activityTypeLabels = [
            'created' => 'Tiket Dibuat',
            'updated' => 'Detail Diperbarui',
            'status_changed' => 'Perubahan Status',
            'note' => 'Catatan Internal',
            'deleted' => 'Dipindahkan ke Sampah',
            'restored' => 'Dipulihkan',
        ];
    @endphp

    {{-- Top Bar / Actions --}}
    <div class="mb-6 flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
        <div class="space-y-2">
            <a
                href="{{ route('tickets.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#1652e8]"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke Semua Tiket</span>
            </a>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-bold tracking-wide text-[#1652e8]">
                    {{ $ticket->code }}
                </span>
                <x-status-badge :status="$ticket->status" />
                <x-priority-badge :priority="$ticket->priority" />

                @if ($isOverdue)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/15">
                        <span class="h-1.5 w-1.5 rounded-full bg-rose-600" aria-hidden="true"></span>
                        <span>Terlambat</span>
                    </span>
                @endif
            </div>
        </div>

        <div class="flex shrink-0 flex-wrap items-center gap-2.5">
            <a
                href="{{ route('tickets.edit', $ticket) }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-semibold text-slate-800 shadow-xs transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
            >
                Edit Tiket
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
                    class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-[13px] font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"
                >
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">
        {{-- Left Column (2/3): Description + Activity Timeline & Note Form --}}
        <div class="space-y-6 xl:col-span-8">
            {{-- Ticket Description Card --}}
            <section class="rounded-[22px] border border-slate-200/75 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)]" aria-labelledby="ticket-title-heading">
                <h2 id="ticket-title-heading" class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                    {{ $ticket->title }}
                </h2>

                <div class="mt-4 border-t border-slate-100 pt-4">
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        Deskripsi Masalah
                    </p>
                    <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $ticket->description }}</div>
                </div>
            </section>

            {{-- Activity Timeline & Internal Note Card --}}
            <section class="rounded-[22px] border border-slate-200/75 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)]" aria-labelledby="activity-heading">
                <div class="mb-5">
                    <h3 id="activity-heading" class="text-lg font-bold tracking-tight text-slate-900">
                        Riwayat Aktivitas &amp; Catatan
                    </h3>
                    <p class="mt-0.5 text-[13px] text-slate-500">
                        Kronologi penanganan tiket dan catatan internal petugas.
                    </p>
                </div>

                {{-- Internal Note Form --}}
                <form
                    method="POST"
                    action="{{ route('tickets.notes.store', $ticket) }}"
                    data-loading-submit="Mengirim..."
                    class="mb-6 rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4"
                >
                    @csrf
                    <label for="internal-note" class="mb-2 block text-xs font-semibold text-slate-700">
                        Tambah Catatan Internal
                    </label>
                    <textarea
                        id="internal-note"
                        name="note"
                        rows="3"
                        required
                        maxlength="2000"
                        placeholder="Tulis hasil pengecekan, tindakan lanjutan, atau koordinasi teknisi..."
                        @if ($errorBag->has('note'))
                            aria-invalid="true"
                            aria-describedby="note-error"
                        @endif
                        @class([
                            'w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-4',
                            'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('note'),
                            'border-slate-200 focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('note'),
                        ])
                    >{{ old('note') }}</textarea>

                    @if ($errorBag->has('note'))
                        <p id="note-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('note') }}</p>
                    @endif

                    <div class="mt-3 flex justify-end">
                        <button
                            type="submit"
                            data-submit-button
                            class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-[#1652e8] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#1244c4] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-75"
                        >
                            Tambah Catatan
                        </button>
                    </div>
                </form>

                {{-- Activity Timeline --}}
                @if ($ticket->activities->isEmpty())
                    <p class="rounded-xl border border-dashed border-slate-200 px-4 py-6 text-center text-xs text-slate-500">
                        Belum ada riwayat aktivitas untuk tiket ini.
                    </p>
                @else
                    <ol class="space-y-3" aria-label="Daftar aktivitas tiket">
                        @foreach ($ticket->activities as $activity)
                            @php
                                $isNote = $activity->type === 'note';
                                $typeLabel = $activityTypeLabels[$activity->type] ?? ucfirst((string) $activity->type);
                            @endphp
                            <li @class([
                                'rounded-2xl border p-4',
                                'border-blue-100 bg-blue-50/45' => $isNote,
                                'border-slate-100 bg-white' => ! $isNote,
                            ])>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span @class([
                                            'inline-block h-2 w-2 rounded-full',
                                            'bg-blue-600' => $isNote,
                                            'bg-emerald-500' => $activity->type === 'created' || $activity->type === 'restored',
                                            'bg-amber-500' => $activity->type === 'status_changed',
                                            'bg-rose-500' => $activity->type === 'deleted',
                                            'bg-slate-400' => ! in_array($activity->type, ['note', 'created', 'restored', 'status_changed', 'deleted'], true),
                                        ]) aria-hidden="true"></span>
                                        <span class="text-xs font-bold text-slate-800">{{ $typeLabel }}</span>
                                        <span class="text-xs text-slate-400">&middot;</span>
                                        <span class="text-xs font-medium text-slate-600">
                                            {{ $activity->user?->name ?? 'Sistem' }}
                                        </span>
                                    </div>
                                    <time
                                        datetime="{{ $activity->created_at?->toIso8601String() }}"
                                        class="text-[11.5px] text-slate-400"
                                    >
                                        {{ $activity->created_at?->format('d M Y, H:i') }}
                                    </time>
                                </div>
                                <p class="mt-2 whitespace-pre-line text-[13.5px] leading-relaxed text-slate-700">{{ $activity->description }}</p>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>

        {{-- Right Column (1/3): Quick Status Switch & Metadata --}}
        <aside class="space-y-6 xl:col-span-4" aria-label="Informasi dan tindakan cepat tiket">
            {{-- Quick Status Switch --}}
            <section class="rounded-[22px] border border-slate-200/75 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)]">
                <h3 class="text-base font-bold text-slate-900">Ubah Status Cepat</h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    Perbarui progres penanganan tiket secara langsung.
                </p>

                <form
                    method="POST"
                    action="{{ route('tickets.update-status', $ticket) }}"
                    data-loading-submit="Memperbarui..."
                    class="mt-4 space-y-3"
                >
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="quick-status" class="sr-only">Status tiket</label>
                        <select
                            id="quick-status"
                            name="status"
                            @if ($errorBag->has('status'))
                                aria-invalid="true"
                                aria-describedby="quick-status-error"
                            @endif
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-900 transition focus:border-[#2563eb] focus:outline-none focus:ring-4 focus:ring-blue-500/15"
                        >
                            @foreach ($statuses as $status)
                                <option
                                    value="{{ $status->value }}"
                                    @selected(($ticket->status?->value ?? $ticket->status) === $status->value)
                                >
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        @if ($errorBag->has('status'))
                            <p id="quick-status-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('status') }}</p>
                        @endif
                    </div>

                    <button
                        type="submit"
                        data-submit-button
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-xl bg-[#1652e8] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#1244c4] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-75"
                    >
                        Perbarui Status
                    </button>
                </form>
            </section>

            {{-- Metadata Details --}}
            <section class="rounded-[22px] border border-slate-200/75 bg-white p-6 shadow-[0_1px_3px_rgba(15,23,42,0.04),0_10px_28px_-14px_rgba(15,23,42,0.08)]">
                <h3 class="text-base font-bold text-slate-900">Informasi Tiket</h3>

                <dl class="mt-4 divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="text-xs font-medium text-slate-500">Kategori</dt>
                        <dd class="text-right text-xs font-semibold text-slate-800">{{ $ticket->category?->name ?? '-' }}</dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="text-xs font-medium text-slate-500">Pelapor</dt>
                        <dd class="text-right">
                            <p class="text-xs font-semibold text-slate-800">{{ $ticket->reporter_name }}</p>
                            @if (filled($ticket->reporter_email))
                                <p class="text-[11px] text-slate-500">{{ $ticket->reporter_email }}</p>
                            @endif
                        </dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="text-xs font-medium text-slate-500">Lokasi</dt>
                        <dd class="text-right text-xs font-semibold text-slate-800">{{ $ticket->location ?: '-' }}</dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="text-xs font-medium text-slate-500">Penanggung Jawab</dt>
                        <dd class="text-right text-xs font-semibold text-slate-800">{{ $ticket->assignee_name ?: 'Belum ditugaskan' }}</dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="text-xs font-medium text-slate-500">Target Penyelesaian</dt>
                        <dd class="text-right">
                            @if ($ticket->due_at)
                                <span @class([
                                    'text-xs font-semibold',
                                    'text-rose-600' => $isOverdue,
                                    'text-slate-800' => ! $isOverdue,
                                ])>
                                    {{ $ticket->due_at->format('d M Y, H:i') }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="text-xs font-medium text-slate-500">Diselesaikan Pada</dt>
                        <dd class="text-right text-xs font-semibold text-slate-800">
                            {{ $ticket->resolved_at ? $ticket->resolved_at->format('d M Y, H:i') : '-' }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-3">
                        <dt class="text-xs font-medium text-slate-500">Dibuat</dt>
                        <dd class="text-right">
                            <p class="text-xs font-semibold text-slate-800">{{ $ticket->created_at?->format('d M Y, H:i') }}</p>
                            <p class="text-[11px] text-slate-500">Oleh {{ $ticket->creator?->name ?? 'Sistem' }}</p>
                        </dd>
                    </div>
                </dl>
            </section>
        </aside>
    </div>
@endsection
