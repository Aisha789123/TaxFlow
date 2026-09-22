@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-extrabold text-indigo-950">Aangiften inkomstenbelasting</h1>
    <p class="mt-1 text-slate-600">Een overzicht van uw aangiften per jaar.</p>

    <div class="mt-6 overflow-hidden rounded-2xl border border-indigo-100 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-indigo-50 text-left text-xs font-semibold uppercase text-indigo-900">
                <tr>
                    <th class="px-5 py-3">Jaar</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Bedrag</th>
                    <th class="px-5 py-3">Deadline</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($taxReturns as $taxReturn)
                    <tr class="hover:bg-indigo-50/50">
                        <td class="px-5 py-3 font-medium">{{ $taxReturn->year }}</td>
                        <td class="px-5 py-3"><x-status-badge :status="$taxReturn->status" /></td>
                        <td class="px-5 py-3">
                            @if (is_null($taxReturn->amount))
                                &mdash;
                            @else
                                &euro; {{ number_format((float) $taxReturn->amount, 2, ',', '.') }}
                            @endif
                        </td>
                        <td class="px-5 py-3">{{ $taxReturn->deadline->format('d-m-Y') }}</td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('tax-returns.show', $taxReturn) }}" class="text-indigo-700 font-medium hover:underline">Bekijken</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-center text-slate-500">Geen aangiften gevonden.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
