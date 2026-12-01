@php
    $isEdit = isset($ticket);
    $errorBag = $errors ?? new \Illuminate\Support\ViewErrorBag;
    $defaultPriority = $isEdit ? ($ticket->priority?->value ?? $ticket->priority) : 'sedang';
    $defaultStatus = $isEdit ? ($ticket->status?->value ?? $ticket->status) : 'baru';
    $defaultDueAt = $isEdit && $ticket->due_at ? $ticket->due_at->format('Y-m-d\TH:i') : '';
    $cancelUrl = $isEdit ? route('tickets.show', $ticket) : route('tickets.index');
    $submitLabel = $isEdit ? 'Simpan Perubahan' : 'Simpan Tiket';
@endphp

<div class="space-y-5">
    {{-- Judul Tiket --}}
    <div>
        <label for="title" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
            Judul tiket <span class="text-rose-600">*</span>
        </label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $ticket->title ?? '') }}"
            placeholder="Contoh: Proyektor ruang R302 tidak menyala"
            required
            maxlength="255"
            @if ($errorBag->has('title'))
                aria-invalid="true"
                aria-describedby="title-error"
            @endif
            @class([
                'w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-4',
                'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('title'),
                'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('title'),
            ])
        >
        @if ($errorBag->has('title'))
            <p id="title-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('title') }}</p>
        @endif
    </div>

    {{-- Deskripsi Masalah --}}
    <div>
        <label for="description" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
            Deskripsi masalah <span class="text-rose-600">*</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            required
            placeholder="Jelaskan kronologi kendala, pesan error, atau dampak yang dialami pelapor..."
            @if ($errorBag->has('description'))
                aria-invalid="true"
                aria-describedby="description-error"
            @endif
            @class([
                'w-full rounded-xl border px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-4',
                'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('description'),
                'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('description'),
            ])
        >{{ old('description', $ticket->description ?? '') }}</textarea>
        <p class="mt-1.5 text-xs text-slate-500">
            Semakin jelas deskripsi, semakin cepat petugas melakukan diagnosis.
        </p>
        @if ($errorBag->has('description'))
            <p id="description-error" class="mt-1 text-xs font-medium text-rose-600">{{ $errorBag->first('description') }}</p>
        @endif
    </div>

    {{-- Two-Column Metadata Grid --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        {{-- Kategori --}}
        <div>
            <label for="category_id" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
                Kategori <span class="text-rose-600">*</span>
            </label>
            <select
                id="category_id"
                name="category_id"
                required
                @if ($errorBag->has('category_id'))
                    aria-invalid="true"
                    aria-describedby="category-error"
                @endif
                @class([
                    'w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 transition focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('category_id'),
                    'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('category_id'),
                ])
            >
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) old('category_id', $ticket->category_id ?? '') === (string) $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @if ($errorBag->has('category_id'))
                <p id="category-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('category_id') }}</p>
            @endif
        </div>

        {{-- Prioritas --}}
        <div>
            <label for="priority" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
                Prioritas <span class="text-rose-600">*</span>
            </label>
            <select
                id="priority"
                name="priority"
                required
                @if ($errorBag->has('priority'))
                    aria-invalid="true"
                    aria-describedby="priority-error"
                @endif
                @class([
                    'w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 transition focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('priority'),
                    'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('priority'),
                ])
            >
                @foreach ($priorities as $priority)
                    <option
                        value="{{ $priority->value }}"
                        @selected(old('priority', $defaultPriority) === $priority->value)
                    >
                        {{ $priority->label() }}
                    </option>
                @endforeach
            </select>
            @if ($errorBag->has('priority'))
                <p id="priority-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('priority') }}</p>
            @endif
        </div>

        {{-- Status --}}
        <div>
            <label for="status" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
                Status <span class="text-rose-600">*</span>
            </label>
            <select
                id="status"
                name="status"
                required
                @if ($errorBag->has('status'))
                    aria-invalid="true"
                    aria-describedby="status-error"
                @endif
                @class([
                    'w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 transition focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('status'),
                    'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('status'),
                ])
            >
                @foreach ($statuses as $status)
                    <option
                        value="{{ $status->value }}"
                        @selected(old('status', $defaultStatus) === $status->value)
                    >
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
            @if ($errorBag->has('status'))
                <p id="status-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('status') }}</p>
            @endif
        </div>

        {{-- Target Penyelesaian --}}
        <div>
            <label for="due_at" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
                Target penyelesaian
            </label>
            <input
                id="due_at"
                name="due_at"
                type="datetime-local"
                value="{{ old('due_at', $defaultDueAt) }}"
                @if ($errorBag->has('due_at'))
                    aria-invalid="true"
                    aria-describedby="due-at-error"
                @endif
                @class([
                    'w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 transition focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('due_at'),
                    'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('due_at'),
                ])
            >
            @if ($errorBag->has('due_at'))
                <p id="due-at-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('due_at') }}</p>
            @endif
        </div>

        {{-- Nama Pelapor --}}
        <div>
            <label for="reporter_name" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
                Nama pelapor <span class="text-rose-600">*</span>
            </label>
            <input
                id="reporter_name"
                name="reporter_name"
                type="text"
                value="{{ old('reporter_name', $ticket->reporter_name ?? '') }}"
                placeholder="Nama mahasiswa, dosen, atau staf"
                required
                maxlength="120"
                @if ($errorBag->has('reporter_name'))
                    aria-invalid="true"
                    aria-describedby="reporter-name-error"
                @endif
                @class([
                    'w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('reporter_name'),
                    'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('reporter_name'),
                ])
            >
            @if ($errorBag->has('reporter_name'))
                <p id="reporter-name-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('reporter_name') }}</p>
            @endif
        </div>

        {{-- Email Pelapor --}}
        <div>
            <label for="reporter_email" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
                Email pelapor
            </label>
            <input
                id="reporter_email"
                name="reporter_email"
                type="email"
                value="{{ old('reporter_email', $ticket->reporter_email ?? '') }}"
                placeholder="nama@kampus.ac.id"
                maxlength="150"
                @if ($errorBag->has('reporter_email'))
                    aria-invalid="true"
                    aria-describedby="reporter-email-error"
                @endif
                @class([
                    'w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('reporter_email'),
                    'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('reporter_email'),
                ])
            >
            @if ($errorBag->has('reporter_email'))
                <p id="reporter-email-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('reporter_email') }}</p>
            @endif
        </div>

        {{-- Lokasi --}}
        <div>
            <label for="location" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
                Lokasi
            </label>
            <input
                id="location"
                name="location"
                type="text"
                value="{{ old('location', $ticket->location ?? '') }}"
                placeholder="Gedung, ruangan, atau laboratorium"
                maxlength="150"
                @if ($errorBag->has('location'))
                    aria-invalid="true"
                    aria-describedby="location-error"
                @endif
                @class([
                    'w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('location'),
                    'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('location'),
                ])
            >
            @if ($errorBag->has('location'))
                <p id="location-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('location') }}</p>
            @endif
        </div>

        {{-- Petugas Penanggung Jawab --}}
        <div>
            <label for="assignee_name" class="mb-1.5 block text-[13px] font-semibold text-slate-800">
                Petugas penanggung jawab
            </label>
            <input
                id="assignee_name"
                name="assignee_name"
                type="text"
                value="{{ old('assignee_name', $ticket->assignee_name ?? '') }}"
                placeholder="Nama teknisi atau petugas"
                maxlength="120"
                @if ($errorBag->has('assignee_name'))
                    aria-invalid="true"
                    aria-describedby="assignee-error"
                @endif
                @class([
                    'w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('assignee_name'),
                    'border-slate-200 bg-white focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('assignee_name'),
                ])
            >
            @if ($errorBag->has('assignee_name'))
                <p id="assignee-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('assignee_name') }}</p>
            @endif
        </div>
    </div>

    {{-- Form Footer Actions --}}
    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
        <a
            href="{{ $cancelUrl }}"
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-[13.5px] font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
        >
            Batal
        </a>

        <button
            type="submit"
            data-submit-button
            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#1652e8] px-6 py-2.5 text-[13.5px] font-semibold text-white shadow-[0_8px_18px_-6px_rgba(22,82,232,0.55)] transition hover:bg-[#1244c4] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-75"
        >
            {{ $submitLabel }}
        </button>
    </div>
</div>
