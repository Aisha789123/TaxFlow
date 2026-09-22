@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-extrabold text-indigo-950">Mijn gegevens</h1>
    <p class="mt-1 text-slate-600">Klantnummer {{ $user->klantnummer }}</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-indigo-100 bg-white shadow-sm p-6">
            <h2 class="font-semibold text-indigo-950">Persoonlijke gegevens</h2>
            <dl class="mt-4 divide-y divide-slate-100">
                <div class="py-3 flex justify-between">
                    <dt class="text-slate-500">Naam</dt>
                    <dd class="font-medium">{{ $user->name }}</dd>
                </div>
                <div class="py-3 flex justify-between">
                    <dt class="text-slate-500">E-mailadres</dt>
                    <dd class="font-medium">{{ $user->email }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-2xl border border-indigo-100 bg-white shadow-sm p-6">
            <h2 class="font-semibold text-indigo-950">Adres &amp; rekening</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-slate-700">Straat</label>
                        <input type="text" name="street" value="{{ old('street', $user->street) }}"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Huisnr.</label>
                        <input type="text" name="house_number" value="{{ old('house_number', $user->house_number) }}"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Postcode</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Plaats</label>
                        <input type="text" name="city" value="{{ old('city', $user->city) }}"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">IBAN</label>
                    <input type="text" name="iban" value="{{ old('iban', $user->iban) }}"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                </div>

                <button type="submit" class="rounded-full bg-indigo-950 px-4 py-2.5 text-white font-semibold hover:bg-indigo-900">
                    Opslaan
                </button>
            </form>
        </div>
    </div>
@endsection
