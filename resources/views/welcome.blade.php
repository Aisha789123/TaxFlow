@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
        <div class="reveal">
            <span class="inline-block rounded-full bg-teal-100 text-teal-800 text-xs font-semibold px-3 py-1">Toeslagen, eenvoudig aangevraagd</span>
            <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-indigo-950 leading-tight">
                Uw toeslagen overzichtelijk op één plek
            </h1>
            <p class="mt-4 text-slate-600 text-lg">
                Met TaxFlow NL vraagt u huurtoeslag, zorgtoeslag en kinderopvangtoeslag aan.
                Daarna ziet u steeds hoe het met uw aanvraag staat.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="rounded-full bg-indigo-950 px-6 py-3 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5 hover:shadow-lg">
                    Inloggen op TaxFlow NL
                </a>
                <a href="{{ route('register') }}" class="rounded-full bg-white px-6 py-3 text-indigo-950 font-semibold border border-indigo-200 transition-all duration-200 hover:bg-indigo-50 hover:-translate-y-0.5 hover:shadow-md">
                    Account aanmaken
                </a>
            </div>
        </div>

        <div class="relative reveal delay-100">
            <img src="{{ asset('images/homepage/hero-tax-forms.jpg') }}"
                 alt="Formulieren en een rekenmachine op tafel"
                 class="w-full h-80 sm:h-96 object-cover rounded-3xl shadow-lg border border-indigo-100 transition-transform duration-500 hover:scale-[1.02]">
        </div>
    </div>

    {{-- Feature cards --}}
    <div class="mt-20">
        <h2 class="text-2xl font-extrabold text-indigo-950 text-center reveal">Wat kunt u met TaxFlow NL?</h2>
        <p class="mt-2 text-slate-600 text-center max-w-2xl mx-auto reveal delay-75">
            Van het aanvragen van een toeslag tot het bijhouden van uw gegevens: alles staat bij elkaar.
        </p>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="reveal rounded-2xl bg-white p-6 shadow-sm border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md delay-0">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h6m-6 4h6M9 8h1M4 6a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-indigo-950">Huurtoeslag</h3>
                <p class="mt-1 text-sm text-slate-600">Vraag huurtoeslag aan met het bedrag van uw maandelijkse huur.</p>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 shadow-sm border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md delay-75">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18M8 17V9m5 8V5m5 12v-6"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-indigo-950">Zorgtoeslag</h3>
                <p class="mt-1 text-sm text-slate-600">Vraag zorgtoeslag aan met de gegevens van uw zorgverzekeraar.</p>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 shadow-sm border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md delay-150">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v12H7l-3 3z"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-indigo-950">Kinderopvangtoeslag</h3>
                <p class="mt-1 text-sm text-slate-600">Vraag kinderopvangtoeslag aan voor uw kinderen die naar de opvang gaan.</p>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 shadow-sm border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md delay-[225ms]">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.5-7 8-7s8 3 8 7"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-indigo-950">Mijn gegevens</h3>
                <p class="mt-1 text-sm text-slate-600">Houd uw adres, IBAN, inkomen, kinderen en partner zelf up-to-date.</p>
            </div>
        </div>
    </div>

    {{-- How it works --}}
    <div class="mt-20 grid gap-10 lg:grid-cols-2 lg:items-center">
        <img src="{{ asset('images/homepage/signing-document.jpg') }}"
             alt="Iemand ondertekent een document"
             class="reveal w-full h-72 sm:h-96 object-cover rounded-3xl shadow-lg border border-indigo-100 order-last lg:order-first transition-transform duration-500 hover:scale-[1.02]">
        <div class="reveal delay-100">
            <h2 class="text-2xl font-extrabold text-indigo-950">In drie stappen geregeld</h2>
            <ol class="mt-6 space-y-6">
                <li class="flex gap-4">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-white text-sm font-bold">1</span>
                    <div>
                        <h3 class="font-semibold text-indigo-950">Maak een account aan</h3>
                        <p class="mt-1 text-sm text-slate-600">Na het inloggen komt u direct op uw persoonlijke overzicht.</p>
                    </div>
                </li>
                <li class="flex gap-4">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-white text-sm font-bold">2</span>
                    <div>
                        <h3 class="font-semibold text-indigo-950">Vraag een toeslag aan</h3>
                        <p class="mt-1 text-sm text-slate-600">Kies een toeslag en vul het korte formulier in. Zolang uw aanvraag in behandeling is, kunt u die nog wijzigen of intrekken.</p>
                    </div>
                </li>
                <li class="flex gap-4">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-white text-sm font-bold">3</span>
                    <div>
                        <h3 class="font-semibold text-indigo-950">Volg uw aanvraag</h3>
                        <p class="mt-1 text-sm text-slate-600">U ziet of uw aanvraag in behandeling is, is goedgekeurd of is afgewezen, met de uitleg van de beoordelaar.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>

    {{-- Trust section --}}
    <div class="mt-20 grid gap-10 lg:grid-cols-2 lg:items-center">
        <div class="reveal">
            <h2 class="text-2xl font-extrabold text-indigo-950">Persoonlijk en overzichtelijk</h2>
            <p class="mt-4 text-slate-600">
                U ziet alleen uw eigen aanvragen en gegevens. Elke aanvraag wordt door een beheerder beoordeeld.
            </p>
            <div class="mt-6 grid grid-cols-2 gap-4">
                <div class="rounded-2xl bg-white p-4 border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                    <p class="text-lg font-extrabold text-indigo-950">Persoonlijk</p>
                    <p class="text-sm text-slate-600">Uw gegevens staan achter uw eigen inlog.</p>
                </div>
                <div class="rounded-2xl bg-white p-4 border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                    <p class="text-lg font-extrabold text-indigo-950">Overzichtelijk</p>
                    <p class="text-sm text-slate-600">Al uw aanvragen en hun status in één lijst.</p>
                </div>
            </div>
        </div>
        <img src="{{ asset('images/homepage/handshake.jpg') }}"
             alt="Handdruk tussen twee mensen als teken van vertrouwen"
             class="reveal w-full h-72 sm:h-96 object-cover rounded-3xl shadow-lg border border-indigo-100 transition-transform duration-500 hover:scale-[1.02] delay-100">
    </div>

    {{-- School project notice --}}
    <div class="reveal mt-20 rounded-2xl bg-white p-4 border border-indigo-100 text-center">
        <p class="text-sm text-slate-600">
            TaxFlow NL is een schoolproject en geen echte website van de overheid. Alle gegevens zijn fictief.
            Vul daarom geen echte persoonsgegevens in.
        </p>
    </div>

    {{-- CTA --}}
    <div class="reveal mt-20 rounded-3xl bg-indigo-950 px-6 py-12 sm:px-12 text-center">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Klaar om te beginnen?</h2>
        <p class="mt-3 text-indigo-200 max-w-xl mx-auto">
            Log in om een toeslag aan te vragen of de status van uw aanvragen te bekijken.
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('login') }}" class="inline-block rounded-full bg-teal-400 text-indigo-950 px-6 py-3 font-semibold transition-all duration-200 hover:bg-teal-300 hover:-translate-y-0.5 hover:shadow-lg">
                Inloggen op TaxFlow NL
            </a>
            <a href="{{ route('register') }}" class="inline-block rounded-full border border-indigo-700 text-white px-6 py-3 font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5">
                Account aanmaken
            </a>
        </div>
    </div>
@endsection
