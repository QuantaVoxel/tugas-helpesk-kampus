@props([
    'type' => null,
    'message' => null,
])

@php
    $resolvedType = $type;
    $resolvedMessage = $message;

    if (! $resolvedMessage) {
        if (session()->has('success')) {
            $resolvedType = 'success';
            $resolvedMessage = session('success');
        } elseif (session()->has('error')) {
            $resolvedType = 'error';
            $resolvedMessage = session('error');
        } elseif (session()->has('warning')) {
            $resolvedType = 'warning';
            $resolvedMessage = session('warning');
        } elseif (session()->has('info') || session()->has('status')) {
            $resolvedType = 'info';
            $resolvedMessage = session('info') ?? session('status');
        }
    }

    $variants = [
        'success' => [
            'container' => 'border-emerald-200 bg-emerald-50/95 text-emerald-900',
            'iconWrap' => 'bg-emerald-100 text-emerald-600',
            'close' => 'text-emerald-600 hover:bg-emerald-100 hover:text-emerald-800',
            'role' => 'status',
        ],
        'error' => [
            'container' => 'border-rose-200 bg-rose-50/95 text-rose-900',
            'iconWrap' => 'bg-rose-100 text-rose-600',
            'close' => 'text-rose-600 hover:bg-rose-100 hover:text-rose-800',
            'role' => 'alert',
        ],
        'warning' => [
            'container' => 'border-amber-200 bg-amber-50/95 text-amber-900',
            'iconWrap' => 'bg-amber-100 text-amber-600',
            'close' => 'text-amber-600 hover:bg-amber-100 hover:text-amber-800',
            'role' => 'alert',
        ],
        'info' => [
            'container' => 'border-blue-200 bg-blue-50/95 text-blue-900',
            'iconWrap' => 'bg-blue-100 text-blue-600',
            'close' => 'text-blue-600 hover:bg-blue-100 hover:text-blue-800',
            'role' => 'status',
        ],
    ];

    $style = $variants[$resolvedType ?? 'info'] ?? $variants['info'];
@endphp

@if (filled($resolvedMessage))
    <div
        data-flash-toast
        role="{{ $style['role'] }}"
        aria-live="polite"
        class="mb-6 flex items-start justify-between gap-3 rounded-2xl border px-4 py-3.5 shadow-sm transition-all duration-200 {{ $style['container'] }}"
    >
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl {{ $style['iconWrap'] }}" aria-hidden="true">
                @if ($resolvedType === 'success')
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                    </svg>
                @elseif ($resolvedType === 'error')
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                @elseif ($resolvedType === 'warning')
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 3.5h.01M10.3 4.3 2.8 17.2A1.8 1.8 0 0 0 4.4 20h15.2a1.8 1.8 0 0 0 1.6-2.8L13.7 4.3a1.9 1.9 0 0 0-3.4 0Z" />
                    </svg>
                @else
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                @endif
            </span>
            <p class="pt-0.5 text-sm font-medium leading-snug">{{ $resolvedMessage }}</p>
        </div>

        <button
            type="button"
            data-toast-dismiss
            aria-label="Tutup notifikasi"
            class="inline-flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-lg transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 {{ $style['close'] }}"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
@endif
