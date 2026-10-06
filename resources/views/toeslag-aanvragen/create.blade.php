@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-xl">
        <a href="{{ route('toeslagen.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">&larr; Naar toeslagenoverzicht</a>

        <h1 class="mt-3 text-2xl font-extrabold text-indigo-950">{{ $typeName }} aanvragen</h1>

        @if ($existing)
            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                U heeft al een aanvraag voor {{ $typeName }} met status
                <span class="font-semibold">{{ \App\Models\ToeslagApplication::STATUSES[$existing->status] ?? $existing->status }}</span>.
                U kunt pas een nieuwe aanvraag indienen nadat deze is ingetrokken of afgewezen.
            </div>
            <a href="{{ route('toeslag-aanvragen.index') }}" class="mt-4 inline-block rounded-full bg-indigo-950 px-5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-900">
                Bekijk mijn aanvragen
            </a>
        @else
            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('toeslag-aanvragen.store', $type) }}" class="mt-6 space-y-4 rounded-2xl bg-white border border-indigo-100 shadow-sm p-6">
                @csrf

                @if ($type === 'huurtoeslag')
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Maandelijkse huur (&euro;)</label>
                        <input type="number" min="0" step="0.01" name="huur_bedrag" value="{{ old('huur_bedrag') }}" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                @elseif ($type === 'zorgtoeslag')
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Zorgverzekeraar</label>
                        <input type="text" name="verzekeraar" value="{{ old('verzekeraar') }}" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Polisnummer (optioneel)</label>
                        <input type="text" name="polisnummer" value="{{ old('polisnummer') }}"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                @elseif ($type === 'kinderopvangtoeslag')
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Aantal kinderen in opvang</label>
                        <input type="number" min="1" max="20" name="kinderen_in_opvang" value="{{ old('kinderen_in_opvang', $defaultChildren ?: 1) }}" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Opvangkosten per maand (&euro;)</label>
                        <input type="number" min="0" step="0.01" name="opvang_kosten_per_maand" value="{{ old('opvang_kosten_per_maand') }}" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-700">Toelichting (optioneel)</label>
                    <textarea name="toelichting" rows="3"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">{{ old('toelichting') }}</textarea>
                </div>

                <button type="submit" class="w-full rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5">
                    Aanvraag indienen
                </button>
            </form>
        @endif
    </div>
@endsection
