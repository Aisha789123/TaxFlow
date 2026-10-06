@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-8">
            <h1 class="text-2xl font-extrabold text-indigo-950">Nieuw wachtwoord instellen</h1>
            <p class="mt-1 text-sm text-slate-500">Kies een nieuw wachtwoord voor uw account.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">E-mailadres</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autofocus
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Nieuw wachtwoord</label>
                    <input id="password" name="password" type="password" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    <p class="mt-1 text-xs text-slate-500">Minimaal 8 tekens.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Bevestig nieuw wachtwoord</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                </div>

                <button type="submit" class="w-full rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5">
                    Wachtwoord opslaan
                </button>
            </form>
        </div>
    </div>
@endsection
