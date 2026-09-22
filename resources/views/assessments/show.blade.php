@extends('layouts.app')

@section('content')
    <a href="{{ route('assessments.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; Terug naar aanslagen</a>

    <h1 class="mt-2 text-2xl font-extrabold text-indigo-950">Aanslag {{ $assessment->reference }}</h1>

    <div class="mt-6 rounded-2xl border border-indigo-100 bg-white shadow-sm p-6 max-w-xl">
        <dl class="divide-y divide-slate-100">
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Type</dt>
                <dd class="font-medium">{{ $assessment->type === 'voorlopige_aanslag' ? 'Voorlopige aanslag' : 'Definitieve aanslag' }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Belastingjaar</dt>
                <dd class="font-medium">{{ $assessment->year }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Bedrag</dt>
                <dd class="font-medium">
                    &euro; {{ number_format((float) $assessment->amount, 2, ',', '.') }}
                    ({{ $assessment->direction === 'te_betalen' ? 'te betalen' : 'te ontvangen' }})
                </dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Vervaldatum</dt>
                <dd class="font-medium">{{ $assessment->due_date->format('d-m-Y') }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Status</dt>
                <dd><x-status-badge :status="$assessment->status" /></dd>
            </div>
        </dl>
    </div>
@endsection
