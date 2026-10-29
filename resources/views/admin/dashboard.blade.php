@extends('layouts.app', ['title' => 'Beheer'])

@section('content')
    <h1 class="text-2xl font-extrabold text-indigo-950">Beheer</h1>
    <p class="mt-1 text-slate-600">Welkom, {{ auth()->user()->name }}. U bent ingelogd als beheerder.</p>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-5">
            <h2 class="font-semibold text-indigo-950">Gebruikers</h2>
            <p class="mt-2 text-3xl font-bold text-indigo-950">{{ $userCount }}</p>
            <p class="mt-1 text-sm text-slate-500">gewone account{{ $userCount === 1 ? '' : 's' }}</p>
            <a href="{{ route('admin.users.index') }}" class="mt-3 inline-block text-sm font-medium text-indigo-700 hover:underline">Gebruikers beheren &rarr;</a>
        </div>

        <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-5">
            <h2 class="font-semibold text-indigo-950">Beheerders</h2>
            <p class="mt-2 text-3xl font-bold text-indigo-950">{{ $adminCount }}</p>
            <p class="mt-1 text-sm text-slate-500">met extra rechten</p>
        </div>

        <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-5">
            <h2 class="font-semibold text-indigo-950">Aanvragen</h2>
            <p class="mt-2 text-3xl font-bold text-indigo-950">{{ $pendingApplications }}</p>
            <p class="mt-1 text-sm text-slate-500">wachten op beoordeling</p>
            <a href="{{ route('admin.applications.index') }}" class="mt-3 inline-block text-sm font-medium text-indigo-700 hover:underline">Aanvragen beoordelen &rarr;</a>
        </div>
    </div>
@endsection
