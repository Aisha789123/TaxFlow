@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
        <div class="reveal">
            <span class="inline-block rounded-full bg-teal-100 text-teal-800 text-xs font-semibold px-3 py-1">Belastingzaken, eenvoudig geregeld</span>
            <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-indigo-950 leading-tight">
                Uw belastingzaken overzichtelijk op één plek
            </h1>
            <p class="mt-4 text-slate-600 text-lg">
                TaxFlow NL bundelt uw aangiften, aanslagen en berichten in één simpele, veilige app.
                Altijd inzicht in uw status, zonder gedoe met losse papieren of postbussen.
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

        <div class="relative reveal" style="transition-delay: 100ms">
            <img src="{{ asset('images/homepage/hero-tax-forms.jpg') }}"
                 alt="Belastingformulieren en een rekenmachine op tafel"
                 class="w-full h-80 sm:h-96 object-cover rounded-3xl shadow-lg border border-indigo-100 transition-transform duration-500 hover:scale-[1.02]">
        </div>
    </div>

    {{-- Feature cards --}}
    <div class="mt-20">
        <h2 class="text-2xl font-extrabold text-indigo-950 text-center reveal">Alles wat u nodig heeft, op één plek</h2>
        <p class="mt-2 text-slate-600 text-center max-w-2xl mx-auto reveal" style="transition-delay: 75ms">
            Van het indienen van uw aangifte tot het opvolgen van berichten: TaxFlow NL houdt het overzichtelijk.
        </p>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="reveal rounded-2xl bg-white p-6 shadow-sm border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md" style="transition-delay: 0ms">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h6m-6 4h6M9 8h1M4 6a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-indigo-950">Aangifte doen</h3>
                <p class="mt-1 text-sm text-slate-600">Start, bewaar en verstuur uw jaarlijkse aangifte inkomstenbelasting.</p>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 shadow-sm border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md" style="transition-delay: 75ms">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18M8 17V9m5 8V5m5 12v-6"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-indigo-950">Aanslagen bekijken</h3>
                <p class="mt-1 text-sm text-slate-600">Zie in één oogopslag wat u moet betalen of terugkrijgt.</p>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 shadow-sm border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md" style="transition-delay: 150ms">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v12H7l-3 3z"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-indigo-950">Berichtenbox</h3>
                <p class="mt-1 text-sm text-slate-600">Ontvang berichten over uw aangiften en aanslagen digitaal.</p>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 shadow-sm border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md" style="transition-delay: 225ms">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.5-7 8-7s8 3 8 7"/></svg>
                </div>
                <h3 class="mt-4 font-semibold text-indigo-950">Mijn gegevens</h3>
                <p class="mt-1 text-sm text-slate-600">Beheer uw adresgegevens en rekeningnummer.</p>
            </div>
        </div>
    </div>

    {{-- How it works --}}
    <div class="mt-20 grid gap-10 lg:grid-cols-2 lg:items-center">
        <img src="{{ asset('images/homepage/signing-document.jpg') }}"
             alt="Iemand ondertekent een document"
             class="reveal w-full h-72 sm:h-96 object-cover rounded-3xl shadow-lg border border-indigo-100 order-last lg:order-first transition-transform duration-500 hover:scale-[1.02]">
        <div class="reveal" style="transition-delay: 100ms">
            <h2 class="text-2xl font-extrabold text-indigo-950">In drie stappen geregeld</h2>
            <ol class="mt-6 space-y-6">
                <li class="flex gap-4">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-white text-sm font-bold">1</span>
                    <div>
                        <h3 class="font-semibold text-indigo-950">Log veilig in</h3>
                        <p class="mt-1 text-sm text-slate-600">Meld u aan met uw persoonlijke account en kom direct bij uw dossier.</p>
                    </div>
                </li>
                <li class="flex gap-4">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-white text-sm font-bold">2</span>
                    <div>
                        <h3 class="font-semibold text-indigo-950">Vul uw aangifte in</h3>
                        <p class="mt-1 text-sm text-slate-600">Doorloop uw aangifte stap voor stap en sla tussentijds op wanneer u wilt.</p>
                    </div>
                </li>
                <li class="flex gap-4">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-white text-sm font-bold">3</span>
                    <div>
                        <h3 class="font-semibold text-indigo-950">Volg de status</h3>
                        <p class="mt-1 text-sm text-slate-600">Ontvang berichten en bekijk uw aanslagen zodra ze beschikbaar zijn.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>

    {{-- Trust section --}}
    <div class="mt-20 grid gap-10 lg:grid-cols-2 lg:items-center">
        <div class="reveal">
            <h2 class="text-2xl font-extrabold text-indigo-950">Betrouwbaar en persoonlijk</h2>
            <p class="mt-4 text-slate-600">
                TaxFlow NL is gebouwd rond duidelijkheid en vertrouwen. Geen ingewikkeld jargon of verborgen stappen &mdash;
                gewoon een helder overzicht van uw aangiften, aanslagen en berichten, met persoonlijke ondersteuning wanneer u die nodig heeft.
            </p>
            <div class="mt-6 grid grid-cols-2 gap-4">
                <div class="rounded-2xl bg-white p-4 border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                    <p class="text-lg font-extrabold text-indigo-950">Veilig</p>
                    <p class="text-sm text-slate-600">Uw gegevens staan achter een persoonlijke inlog.</p>
                </div>
                <div class="rounded-2xl bg-white p-4 border border-indigo-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                    <p class="text-lg font-extrabold text-indigo-950">Overzichtelijk</p>
                    <p class="text-sm text-slate-600">Eén dashboard voor al uw belastingzaken.</p>
                </div>
            </div>
        </div>
        <img src="{{ asset('images/homepage/handshake.jpg') }}"
             alt="Handdruk tussen twee mensen als teken van vertrouwen"
             class="reveal w-full h-72 sm:h-96 object-cover rounded-3xl shadow-lg border border-indigo-100 transition-transform duration-500 hover:scale-[1.02]" style="transition-delay: 100ms">
    </div>

    {{-- CTA --}}
    <div class="reveal mt-20 rounded-3xl bg-indigo-950 px-6 py-12 sm:px-12 text-center">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Klaar om te beginnen?</h2>
        <p class="mt-3 text-indigo-200 max-w-xl mx-auto">
            Log in op uw account en beheer uw aangiften, aanslagen en berichten vanaf één centrale plek.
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
