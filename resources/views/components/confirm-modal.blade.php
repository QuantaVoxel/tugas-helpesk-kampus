<div
    id="confirm-modal"
    data-confirm-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-modal-title"
    aria-describedby="confirm-modal-message"
    hidden
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
>
    {{-- Backdrop --}}
    <div
        data-confirm-backdrop
        class="fixed inset-0 bg-slate-950/55 backdrop-blur-[2px] transition-opacity"
        aria-hidden="true"
    ></div>

    {{-- Dialog Panel --}}
    <div
        data-confirm-panel
        class="relative z-10 w-full max-w-md rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xl"
    >
        <div class="flex items-start gap-4">
            <div
                data-confirm-icon
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600"
                aria-hidden="true"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 3.5h.01M10.3 4.3 2.8 17.2A1.8 1.8 0 0 0 4.4 20h15.2a1.8 1.8 0 0 0 1.6-2.8L13.7 4.3a1.9 1.9 0 0 0-3.4 0Z" />
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <h2 id="confirm-modal-title" data-confirm-title class="text-base font-bold text-slate-900">
                    Konfirmasi tindakan
                </h2>
                <p id="confirm-modal-message" data-confirm-message class="mt-1.5 text-sm leading-relaxed text-slate-600">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </p>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
            <button
                type="button"
                data-confirm-cancel
                class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
            >
                Batal
            </button>
            <button
                type="button"
                data-confirm-accept
                class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
            >
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
