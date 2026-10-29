@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-extrabold text-indigo-950">Toeslagen</h1>
    <p class="mt-1 text-slate-600">
        Op basis van uw inkomen en gezinssituatie bekijken we automatisch voor welke toeslagen u mogelijk in aanmerking komt.
    </p>

    @if (collect($eligibility)->contains('status', 'onvolledig'))
        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Vul uw jaarinkomen aan bij <a href="{{ route('profile.show') }}" class="font-semibold underline">Mijn gegevens</a> om een volledige check te krijgen.
        </div>
    @endif

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @php
            $icons = [
                'huurtoeslag' => '<path d="M4 11.5 12 4l8 7.5M6 10v9h12v-9" />',
                'zorgtoeslag' => '<path d="M12 21s-7-4.35-9.5-8.5C.7 8.9 2.4 5.5 6 5c2-.3 3.6.7 6 3 2.4-2.3 4-3.3 6-3 3.6.5 5.3 3.9 3.5 8-2.5 4.15-9.5 8.5-9.5 8.5Z" />',
                'kinderopvangtoeslag' => '<circle cx="12" cy="7" r="3" /><path d="M5 20c0-3.5 3-6 7-6s7 2.5 7 6" />',
            ];
        @endphp

        @foreach ($catalog as $key => $toeslag)
            @php($result = $eligibility[$key])
            <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-6 flex flex-col">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$key] !!}</svg>
                    </div>
                    <h2 class="font-semibold text-indigo-950">{{ $toeslag['name'] }}</h2>
                </div>

                <p class="mt-3 text-sm text-slate-600 flex-1">{{ $toeslag['description'] }}</p>

                <div class="mt-4">
                    <x-status-badge :status="$result['status']" />
                    <p class="mt-2 text-xs text-slate-500">{{ $result['message'] }}</p>
                </div>

                @if ($activeApplications->has($key))
                    <a href="{{ route('toeslag-aanvragen.index') }}"
                        class="mt-5 block w-full rounded-full border border-indigo-950 px-4 py-2 text-center text-sm font-semibold text-indigo-950 transition hover:bg-indigo-950 hover:text-white">
                        Bekijk uw aanvraag
                    </a>
                @else
                    <a href="{{ route('toeslag-aanvragen.create', $key) }}"
                        class="mt-5 block w-full rounded-full bg-indigo-950 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-indigo-900">
                        Aanvragen
                    </a>
                @endif
            </div>
        @endforeach
    </div>

    <p class="mt-6 text-xs text-slate-400">
        Deze inschatting is indicatief en gebaseerd op de gegevens in uw profiel. Er kunnen geen rechten aan worden ontleend.
    </p>
@endsection
