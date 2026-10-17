@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-extrabold text-indigo-950">Mijn aanslagen</h1>
    <p class="mt-1 text-slate-600">Voorlopige en definitieve aanslagen inkomstenbelasting.</p>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-indigo-100 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-indigo-50 text-left text-xs font-semibold uppercase text-indigo-900">
                <tr>
                    <th class="px-5 py-3">Referentie</th>
                    <th class="px-5 py-3">Type</th>
                    <th class="px-5 py-3">Jaar</th>
                    <th class="px-5 py-3">Bedrag</th>
                    <th class="px-5 py-3">Vervaldatum</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($assessments as $assessment)
                    <tr class="hover:bg-indigo-50/50">
                        <td class="px-5 py-3 font-mono text-xs">{{ $assessment->reference }}</td>
                        <td class="px-5 py-3">{{ $assessment->type === 'voorlopige_aanslag' ? 'Voorlopig' : 'Definitief' }}</td>
                        <td class="px-5 py-3">{{ $assessment->year }}</td>
                        <td class="px-5 py-3">
                            &euro; {{ number_format((float) $assessment->amount, 2, ',', '.') }}
                            <span class="text-xs text-slate-400">({{ $assessment->direction === 'te_betalen' ? 'te betalen' : 'te ontvangen' }})</span>
                        </td>
                        <td class="px-5 py-3">{{ $assessment->due_date->format('d-m-Y') }}</td>
                        <td class="px-5 py-3"><x-status-badge :status="$assessment->status" /></td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('assessments.show', $assessment) }}" class="text-indigo-700 font-medium hover:underline">Bekijken</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-6 text-center text-slate-500">Geen aanslagen gevonden.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
