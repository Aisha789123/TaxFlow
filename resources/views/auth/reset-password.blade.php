@extends('layouts.app', ['title' => 'Nieuw wachtwoord instellen', 'centered' => true])

@section('content')
    <x-auth-card title="Nieuw wachtwoord instellen" intro="Kies een nieuw wachtwoord voor uw account.">
        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <x-auth-input name="email" type="email" label="E-mailadres" :value="old('email', $email)" autocomplete="email" autofocus />

            <x-auth-input name="password" type="password" label="Nieuw wachtwoord" autocomplete="new-password" hint="Minimaal 8 tekens." />

            <x-auth-input name="password_confirmation" type="password" label="Nieuw wachtwoord bevestigen" autocomplete="new-password" />

            <button type="submit" class="w-full rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400">
                Wachtwoord opslaan
            </button>
        </form>

        <x-slot:links>
            <a href="{{ route('login') }}" class="font-medium text-indigo-700 hover:underline">Terug naar inloggen</a>
        </x-slot:links>
    </x-auth-card>
@endsection
