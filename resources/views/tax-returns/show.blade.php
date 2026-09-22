@extends('layouts.app')

@section('content')
    <a href="{{ route('tax-returns.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; Terug naar aangiften</a>

    <h1 class="mt-2 text-2xl font-extrabold text-indigo-950">Aangifte inkomstenbelasting {{ $taxReturn->year }}</h1>

    <div class="mt-6 rounded-2xl border border-indigo-100 bg-white shadow-sm p-6 max-w-xl">
        <dl class="divide-y divide-slate-100">
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Status</dt>
                <dd><x-status-badge :status="$taxReturn->status" /></dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Bedrag</dt>
                <dd class="font-medium">
                    @if (is_null($taxReturn->amount))
                        Nog niet bekend
                    @else
                        &euro; {{ number_format((float) $taxReturn->amount, 2, ',', '.') }}
                        {{ $taxReturn->amount < 0 ? '(te betalen)' : '(te ontvangen)' }}
                    @endif
                </dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Ingediend op</dt>
                <dd class="font-medium">{{ $taxReturn->submitted_at?->format('d-m-Y H:i') ?? 'Nog niet ingediend' }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="text-slate-500">Deadline</dt>
                <dd class="font-medium">{{ $taxReturn->deadline->format('d-m-Y') }}</dd>
            </div>
        </dl>
    </div>
@endsection
