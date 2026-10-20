@extends('layouts.app', ['title' => 'Wachtwoord vergeten', 'centered' => true])

@section('content')
    <x-auth-card title="Wachtwoord vergeten" intro="Vul uw e-mailadres in. U ontvangt dan per e-mail een link waarmee u een nieuw wachtwoord kunt instellen.">
        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf

            <x-auth-input name="email" type="email" label="E-mailadres" :value="old('email')" autocomplete="email" autofocus />

            <button type="submit" class="w-full rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400">
                Resetlink versturen
            </button>
        </form>

        <x-slot:links>
            <a href="{{ route('login') }}" class="font-medium text-indigo-700 hover:underline">Terug naar inloggen</a>
        </x-slot:links>
    </x-auth-card>
@endsection
