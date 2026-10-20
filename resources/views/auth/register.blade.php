@extends('layouts.app', ['title' => 'Account aanmaken', 'centered' => true])

@section('content')
    <x-auth-card title="Account aanmaken" intro="Maak een account aan om toeslagen aan te vragen en de status van uw aanvragen te volgen.">
        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf

            <x-auth-input name="name" label="Volledige naam" :value="old('name')" autocomplete="name" autofocus />

            <x-auth-input name="email" type="email" label="E-mailadres" :value="old('email')" autocomplete="email" />

            <x-auth-input name="password" type="password" label="Wachtwoord" autocomplete="new-password" hint="Minimaal 8 tekens." />

            <x-auth-input name="password_confirmation" type="password" label="Wachtwoord bevestigen" autocomplete="new-password" />

            <button type="submit" class="w-full rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400">
                Account aanmaken
            </button>
        </form>

        <x-slot:links>
            Heeft u al een account? <a href="{{ route('login') }}" class="font-medium text-indigo-700 hover:underline">Inloggen</a>
        </x-slot:links>
    </x-auth-card>
@endsection
