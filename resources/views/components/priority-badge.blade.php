@props(['priority'])

@php
    $value = $priority instanceof \BackedEnum ? $priority->value : (string) $priority;
    $normalized = strtolower(trim($value));

    $styles = [
        'rendah' => [
            'label' => 'Rendah',
            'badge' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-600/10',
            'dot' => 'bg-slate-500',
        ],
        'sedang' => [
            'label' => 'Sedang',
            'badge' => 'bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-600/15',
            'dot' => 'bg-orange-500',
        ],
        'tinggi' => [
            'label' => 'Tinggi',
            'badge' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/15',
            'dot' => 'bg-rose-600',
        ],
    ];

    $style = $styles[$normalized] ?? [
        'label' => ucfirst($value ?: 'Normal'),
        'badge' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-600/10',
        'dot' => 'bg-slate-500',
    ];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold leading-none whitespace-nowrap {$style['badge']}"]) }}>
    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $style['dot'] }}" aria-hidden="true"></span>
    <span>{{ $style['label'] }}</span>
</span>
