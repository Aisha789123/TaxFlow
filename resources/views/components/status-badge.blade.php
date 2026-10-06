@php
    $colors = [
        'te_starten' => 'bg-slate-100 text-slate-700',
        'in_behandeling' => 'bg-amber-100 text-amber-800',
        'afgehandeld' => 'bg-emerald-100 text-emerald-800',
        'open' => 'bg-amber-100 text-amber-800',
        'betaald' => 'bg-emerald-100 text-emerald-800',
        'verrekend' => 'bg-sky-100 text-sky-800',
        'in_aanmerking' => 'bg-emerald-100 text-emerald-800',
        'mogelijk_in_aanmerking' => 'bg-amber-100 text-amber-800',
        'niet_in_aanmerking' => 'bg-slate-100 text-slate-600',
        'onvolledig' => 'bg-slate-100 text-slate-600',
        'goedgekeurd' => 'bg-emerald-100 text-emerald-800',
        'afgewezen' => 'bg-red-100 text-red-700',
        'ingetrokken' => 'bg-slate-100 text-slate-600',
    ];

    $labels = [
        'te_starten' => 'Te starten',
        'in_behandeling' => 'In behandeling',
        'afgehandeld' => 'Afgehandeld',
        'open' => 'Open',
        'betaald' => 'Betaald',
        'verrekend' => 'Verrekend',
        'in_aanmerking' => 'U komt in aanmerking',
        'mogelijk_in_aanmerking' => 'Mogelijk in aanmerking',
        'niet_in_aanmerking' => 'Niet in aanmerking',
        'onvolledig' => 'Gegevens onvolledig',
        'goedgekeurd' => 'Goedgekeurd',
        'afgewezen' => 'Afgewezen',
        'ingetrokken' => 'Ingetrokken',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $colors[$status] ?? 'bg-slate-100 text-slate-700' }}">
    {{ $labels[$status] ?? $status }}
</span>
