@extends('layouts.app')

@section('content')
    <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <span class="inline-block rounded-full bg-teal-100 text-teal-800 text-xs font-semibold px-3 py-1">Schoolproject demo</span>
            <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-indigo-950 leading-tight">
                Uw belastingzaken overzichtelijk op één plek
            </h1>
            <p class="mt-4 text-slate-600 text-lg">
                TaxFlow NL bundelt uw aangiften, aanslagen en berichten in één simpele app.
                Dit is een demo-omgeving met fictieve gegevens, gemaakt als schoolproject om te laten zien hoe zo'n portaal werkt.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="rounded-full bg-indigo-950 px-6 py-3 text-white font-semibold hover:bg-indigo-900">
                    Inloggen op TaxFlow NL
                </a>
            </div>
            <p class="mt-4 text-sm text-slate-500">
                Demo-inloggegevens: <span class="font-mono">demo@taxflow.test</span> / <span class="font-mono">password</span>
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-white p-5 shadow-sm border border-indigo-100">
                <h2 class="font-semibold text-indigo-950">Aangifte doen</h2>
                <p class="mt-1 text-sm text-slate-600">Start, bewaar en verstuur uw jaarlijkse aangifte inkomstenbelasting.</p>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm border border-indigo-100">
                <h2 class="font-semibold text-indigo-950">Aanslagen bekijken</h2>
                <p class="mt-1 text-sm text-slate-600">Zie in één oogopslag wat u moet betalen of terugkrijgt.</p>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm border border-indigo-100">
                <h2 class="font-semibold text-indigo-950">Berichtenbox</h2>
                <p class="mt-1 text-sm text-slate-600">Ontvang berichten over uw aangiften en aanslagen digitaal.</p>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm border border-indigo-100">
                <h2 class="font-semibold text-indigo-950">Mijn gegevens</h2>
                <p class="mt-1 text-sm text-slate-600">Beheer uw adresgegevens en rekeningnummer.</p>
            </div>
        </div>
    </div>
@endsection
