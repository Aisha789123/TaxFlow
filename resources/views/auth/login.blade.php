@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-8">
            <h1 class="text-2xl font-extrabold text-indigo-950">Inloggen bij TaxFlow NL</h1>
            <p class="mt-1 text-sm text-slate-500">Demo-omgeving &mdash; gebruik de testgegevens hieronder.</p>

            <div class="mt-4 rounded-xl bg-teal-50 border border-teal-100 px-4 py-3 text-sm text-slate-600">
                E-mail: <span class="font-mono">demo@taxflow.test</span><br>
                Wachtwoord: <span class="font-mono">password</span>
            </div>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">E-mailadres</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Wachtwoord</label>
                    <input id="password" name="password" type="password" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    Ingelogd blijven
                </label>

                <button type="submit" class="w-full rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold hover:bg-indigo-900">
                    Inloggen
                </button>
            </form>
        </div>
    </div>
@endsection
