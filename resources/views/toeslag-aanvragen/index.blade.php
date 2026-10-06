@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-indigo-950">Mijn aanvragen</h1>
            <p class="mt-1 text-slate-600">Overzicht van al uw ingediende toeslagaanvragen.</p>
        </div>
        <a href="{{ route('toeslagen.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">
            &larr; Naar toeslagenoverzicht
        </a>
    </div>

    <div class="mt-6 rounded-2xl bg-white border border-indigo-100 shadow-sm divide-y divide-slate-100">
        @forelse ($applications as $aanvraag)
            <div class="p-5">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-semibold text-indigo-950">{{ $aanvraag->typeLabel() }}</h2>
                            <x-status-badge :status="$aanvraag->status" />
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            Ingediend op {{ $aanvraag->created_at->format('d-m-Y') }}
                        </p>

                        @if (! empty($aanvraag->details))
                            <dl class="mt-3 grid grid-cols-2 gap-x-6 gap-y-1 text-sm max-w-md">
                                @foreach ($aanvraag->details as $key => $value)
                                    <dt class="text-slate-500">{{ ucfirst(str_replace('_', ' ', $key)) }}</dt>
                                    <dd class="font-medium text-slate-800">{{ $value }}</dd>
                                @endforeach
                            </dl>
                        @endif

                        @if ($aanvraag->toelichting)
                            <p class="mt-3 text-sm text-slate-600 italic">&ldquo;{{ $aanvraag->toelichting }}&rdquo;</p>
                        @endif

                        @if ($aanvraag->admin_notitie)
                            <p class="mt-3 text-sm text-slate-700 rounded-lg bg-slate-50 border border-slate-200 px-3 py-2">
                                <span class="font-semibold">Toelichting Belastingdienst:</span> {{ $aanvraag->admin_notitie }}
                            </p>
                        @endif
                    </div>

                    @if ($aanvraag->isPending())
                        <div class="flex flex-col gap-2 shrink-0">
                            <a href="{{ route('toeslag-aanvragen.edit', $aanvraag) }}"
                                class="rounded-full border border-indigo-950 px-4 py-1.5 text-center text-sm font-semibold text-indigo-950 transition hover:bg-indigo-950 hover:text-white">
                                Wijzigen
                            </a>
                            <form method="POST" action="{{ route('toeslag-aanvragen.cancel', $aanvraag) }}"
                                onsubmit="return confirm('Weet u zeker dat u deze aanvraag wilt intrekken?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full rounded-full border border-slate-300 px-4 py-1.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                                    Intrekken
                                </button>
                            </form>
                            <form method="POST" action="{{ route('toeslag-aanvragen.destroy', $aanvraag) }}"
                                onsubmit="return confirm('Weet u zeker dat u deze aanvraag wilt verwijderen? Dit kan niet ongedaan worden gemaakt.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full rounded-full border border-red-200 px-4 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-50">
                                    Verwijderen
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8 text-center">
                <p class="text-slate-500">U heeft nog geen toeslagaanvragen ingediend.</p>
                <a href="{{ route('toeslagen.index') }}" class="mt-3 inline-block rounded-full bg-indigo-950 px-5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-900">
                    Bekijk beschikbare toeslagen
                </a>
            </div>
        @endforelse
    </div>
@endsection
