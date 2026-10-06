@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-extrabold text-indigo-950">Mijn gegevens</h1>
    <p class="mt-1 text-slate-600">Klantnummer {{ $user->klantnummer }}</p>

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('PATCH')

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-indigo-100 bg-white shadow-sm p-6">
                <h2 class="font-semibold text-indigo-950">Persoonlijke gegevens</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Naam</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">E-mailadres</label>
                        <input type="email" value="{{ $user->email }}" disabled
                            class="mt-1 block w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-slate-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Geboortedatum</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-indigo-100 bg-white shadow-sm p-6">
                <h2 class="font-semibold text-indigo-950">Adres &amp; rekening</h2>
                <div class="mt-4 space-y-4">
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
                </div>
            </div>

            <div class="rounded-2xl border border-indigo-100 bg-white shadow-sm p-6">
                <h2 class="font-semibold text-indigo-950">Gezinssituatie &amp; inkomen</h2>
                <p class="mt-1 text-sm text-slate-500">Deze gegevens gebruiken we om te bepalen voor welke toeslagen u in aanmerking komt.</p>
                <div class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Aantal kinderen</label>
                        <input type="number" min="0" max="20" name="number_of_children" value="{{ old('number_of_children', $user->number_of_children) }}"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Bruto jaarinkomen (&euro;)</label>
                        <input type="number" min="0" step="0.01" name="annual_income" value="{{ old('annual_income', $user->annual_income) }}"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                    </div>

                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" id="has_partner" name="has_partner" value="1"
                            {{ old('has_partner', $user->has_partner) ? 'checked' : '' }}
                            class="rounded border-slate-300">
                        Ik heb een fiscaal partner
                    </label>

                    <div id="partner-fields" class="space-y-4 {{ old('has_partner', $user->has_partner) ? '' : 'hidden' }}">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Naam partner</label>
                            <input type="text" name="partner_name" value="{{ old('partner_name', $user->partner_name) }}"
                                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Geboortedatum partner</label>
                                <input type="date" name="partner_date_of_birth" value="{{ old('partner_date_of_birth', optional($user->partner_date_of_birth)->format('Y-m-d')) }}"
                                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Jaarinkomen partner (&euro;)</label>
                                <input type="number" min="0" step="0.01" name="partner_income" value="{{ old('partner_income', $user->partner_income) }}"
                                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-indigo-100 bg-white shadow-sm p-6">
                <h2 class="font-semibold text-indigo-950">Overzicht</h2>
                <dl class="mt-4 divide-y divide-slate-100">
                    <div class="py-3 flex justify-between">
                        <dt class="text-slate-500">Klantnummer</dt>
                        <dd class="font-medium">{{ $user->klantnummer }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-slate-500">E-mailadres</dt>
                        <dd class="font-medium">{{ $user->email }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-slate-500">Fiscaal partner</dt>
                        <dd class="font-medium">{{ $user->has_partner ? 'Ja' : 'Nee' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <button type="submit" class="rounded-full bg-indigo-950 px-6 py-2.5 text-white font-semibold transition-all duration-200 hover:bg-indigo-900 hover:-translate-y-0.5">
            Gegevens opslaan
        </button>
    </form>

    <div class="mt-6 rounded-2xl border border-indigo-100 bg-white shadow-sm p-6 max-w-xl">
        <h2 class="font-semibold text-indigo-950">Wachtwoord wijzigen</h2>
        <form method="POST" action="{{ route('profile.password.update') }}" class="mt-4 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-slate-700">Huidig wachtwoord</label>
                <input type="password" name="current_password" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Nieuw wachtwoord</label>
                <input type="password" name="password" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Bevestig nieuw wachtwoord</label>
                <input type="password" name="password_confirmation" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
            </div>

            <button type="submit" class="rounded-full border border-indigo-950 px-6 py-2.5 text-indigo-950 font-semibold transition-all duration-200 hover:bg-indigo-950 hover:text-white">
                Wachtwoord wijzigen
            </button>
        </form>
    </div>

    <script>
        document.getElementById('has_partner')?.addEventListener('change', function (event) {
            document.getElementById('partner-fields')?.classList.toggle('hidden', !event.target.checked);
        });
    </script>
@endsection
