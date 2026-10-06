@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-8">
            <h1 class="text-2xl font-extrabold text-indigo-950">Wachtwoord vergeten</h1>
            <p class="mt-1 text-sm text-slate-500">
                Vul uw e-mailadres in en we sturen u een link waarmee u een nieuw wachtwoord kunt instellen.
            </p>

            @if (session('status'))
                <div class="mt-4 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">E-mailadres</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                </div>

                <button type="submit" class="w-full rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5">
                    Verstuur resetlink
                </button>
            </form>

            <p class="mt-6 text-sm text-slate-500 text-center">
                <a href="{{ route('login') }}" class="font-medium text-indigo-700 hover:underline">Terug naar inloggen</a>
            </p>
        </div>
    </div>
@endsection
