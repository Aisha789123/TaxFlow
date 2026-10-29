<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'TaxFlow NL' }} &mdash; Toeslagen online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-teal-50 font-sans text-slate-900 antialiased">

    @auth
        <div class="flex min-h-screen flex-col md:flex-row">
            {{-- Small screens: the sidebar below is hidden until the Menu button opens it (see navigation.js). --}}
            <header class="flex items-center justify-between border-b border-indigo-100 bg-white/70 px-5 py-3 md:hidden">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-lg font-extrabold tracking-tight text-indigo-950">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-teal-400 text-indigo-950 font-black text-sm">TF</span>
                    TaxFlow NL
                </a>
                <div class="flex items-center gap-4">
                    <button type="button" aria-controls="hoofdmenu" aria-expanded="false" class="rounded-lg border border-indigo-200 px-3 py-1.5 text-sm font-medium text-indigo-700 hover:bg-indigo-50">
                        Menu
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-indigo-700">Uitloggen</button>
                    </form>
                </div>
            </header>

            <aside id="hoofdmenu" class="hidden md:flex w-full md:w-60 shrink-0 flex-col bg-indigo-950 text-indigo-100">
                <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 px-5 py-5 text-lg font-extrabold tracking-tight text-white">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-teal-400 text-indigo-950 font-black">TF</span>
                    TaxFlow NL
                </a>
                <nav aria-label="Hoofdmenu" class="mt-4 flex-1 space-y-1 px-3 text-sm font-medium">
                    <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('dashboard') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Overzicht</a>
                    <a href="{{ route('toeslagen.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('toeslagen.index') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Toeslagen</a>
                    <a href="{{ route('toeslag-aanvragen.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('toeslag-aanvragen.*') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Mijn aanvragen</a>
                    <a href="{{ route('tax-returns.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('tax-returns.*') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Aangiften</a>
                    <a href="{{ route('assessments.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('assessments.*') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Aanslagen</a>
                    <a href="{{ route('messages.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('messages.*') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Berichten</a>
                    <a href="{{ route('profile.show') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('profile.*') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Mijn gegevens</a>

                    @if (auth()->user()->isAdmin())
                        <p class="px-3 pt-5 pb-1 text-xs font-semibold uppercase tracking-wider text-teal-300">Beheer</p>
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Beheeroverzicht</a>
                        <a href="{{ route('admin.users.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Gebruikers</a>
                        <a href="{{ route('admin.applications.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.applications.*') ? 'bg-indigo-800 text-white' : 'hover:bg-indigo-900' }}">Aanvragen</a>
                    @endif
                </nav>
                <form method="POST" action="{{ route('logout') }}" class="px-3 pb-5">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-indigo-800 px-3 py-2 text-sm font-medium hover:bg-indigo-900">
                        Uitloggen
                    </button>
                </form>
            </aside>

            <div class="flex-1">
                <main>
                    <div class="mx-auto max-w-5xl px-4 sm:px-6 py-8 w-full">
                        @if (session('status'))
                            <div class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                {{ session('error') }}
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    @else
        {{-- Column layout keeps the footer at the bottom of the window when a page has little content. --}}
        <div class="flex min-h-screen flex-col">
            <header class="bg-indigo-950 text-white">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 py-4 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-extrabold tracking-tight">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-teal-400 text-indigo-950 font-black">TF</span>
                        TaxFlow NL
                    </a>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('register') }}" class="hidden sm:inline text-sm font-semibold text-indigo-100 hover:text-white">
                            Account aanmaken
                        </a>
                        <a href="{{ route('login') }}" class="rounded-full bg-teal-400 text-indigo-950 px-5 py-2 text-sm font-semibold transition-colors hover:bg-teal-300">
                            Inloggen
                        </a>
                    </div>
                </div>
            </header>

            {{-- Pages can pass 'centered' => true to place their content vertically between header and footer. --}}
            <main @class(['flex-1', 'flex flex-col justify-center' => $centered ?? false])>
                <div class="mx-auto max-w-6xl px-4 sm:px-6 py-8 w-full">
                    @if (session('status'))
                        <div class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="text-slate-400 text-sm">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 py-6 flex flex-col sm:flex-row gap-2 sm:justify-between">
                    <p>&copy; {{ date('Y') }} TaxFlow NL. Alle rechten voorbehouden.</p>
                </div>
            </footer>
        </div>
    @endauth
</body>
</html>
