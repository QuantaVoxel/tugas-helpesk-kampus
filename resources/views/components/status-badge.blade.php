@props(['status'])

@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $normalized = strtolower(trim($value));

    $styles = [
        'baru' => [
            'label' => 'Baru',
            'badge' => 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/10',
            'dot' => 'bg-blue-600',
        ],
        'diproses' => [
            'label' => 'Diproses',
            'badge' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/15',
            'dot' => 'bg-amber-500',
        ],
        'menunggu' => [
            'label' => 'Menunggu',
            'badge' => 'bg-purple-50 text-purple-700 ring-1 ring-inset ring-purple-600/10',
            'dot' => 'bg-purple-600',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'badge' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/15',
            'dot' => 'bg-emerald-500',
        ],
    ];

    $style = $styles[$normalized] ?? [
        'label' => ucfirst($value ?: 'Tidak diketahui'),
        'badge' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-600/10',
        'dot' => 'bg-slate-500',
    ];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold leading-none whitespace-nowrap {$style['badge']}"]) }}>
    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $style['dot'] }}" aria-hidden="true"></span>
    <span>{{ $style['label'] }}</span>
</span>
