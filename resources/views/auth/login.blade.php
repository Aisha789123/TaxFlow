@extends('layouts.app', ['title' => 'Inloggen', 'centered' => true])

@section('content')
    <x-auth-card title="Inloggen bij TaxFlow NL" intro="Log in met uw e-mailadres en wachtwoord.">
        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <x-auth-input name="email" type="email" label="E-mailadres" :value="old('email')" autocomplete="email" autofocus />

            <x-auth-input name="password" type="password" label="Wachtwoord" autocomplete="current-password" />

            <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    Ingelogd blijven
                </label>
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-indigo-700 hover:underline">Wachtwoord vergeten?</a>
            </div>

            <button type="submit" class="w-full rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400">
                Inloggen
            </button>
        </form>

        <x-slot:links>
            Nog geen account? <a href="{{ route('register') }}" class="font-medium text-indigo-700 hover:underline">Account aanmaken</a>
        </x-slot:links>
    </x-auth-card>
@endsection
