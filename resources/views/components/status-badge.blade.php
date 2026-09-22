@php
    $colors = [
        'te_starten' => 'bg-slate-100 text-slate-700',
        'in_behandeling' => 'bg-amber-100 text-amber-800',
        'afgehandeld' => 'bg-emerald-100 text-emerald-800',
        'open' => 'bg-amber-100 text-amber-800',
        'betaald' => 'bg-emerald-100 text-emerald-800',
        'verrekend' => 'bg-sky-100 text-sky-800',
    ];

    $labels = [
        'te_starten' => 'Te starten',
        'in_behandeling' => 'In behandeling',
        'afgehandeld' => 'Afgehandeld',
        'open' => 'Open',
        'betaald' => 'Betaald',
        'verrekend' => 'Verrekend',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $colors[$status] ?? 'bg-slate-100 text-slate-700' }}">
    {{ $labels[$status] ?? $status }}
</span>
