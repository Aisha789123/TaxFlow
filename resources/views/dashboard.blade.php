@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-extrabold text-indigo-950">Overzicht</h1>
    <p class="mt-1 text-slate-600">Welkom, {{ auth()->user()->name }}. Klantnummer {{ auth()->user()->klantnummer }}.</p>

    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('toeslagen.index') }}" class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-5 hover:border-indigo-400 transition">
            <h2 class="font-semibold text-indigo-950">Toeslagen</h2>
            <p class="mt-2 text-3xl font-bold text-indigo-950">{{ $eligibleToeslagenCount }}</p>
            <p class="mt-1 text-sm text-slate-500">mogelijk voor u beschikbaar</p>
        </a>

        <a href="{{ route('tax-returns.index') }}" class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-5 hover:border-indigo-400 transition">
            <h2 class="font-semibold text-indigo-950">Aangiften</h2>
            <p class="mt-2 text-3xl font-bold text-indigo-950">{{ $taxReturns->count() }}</p>
            <p class="mt-1 text-sm text-slate-500">bekend in het systeem</p>
        </a>

        <a href="{{ route('assessments.index') }}" class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-5 hover:border-indigo-400 transition">
            <h2 class="font-semibold text-indigo-950">Aanslagen</h2>
            <p class="mt-2 text-3xl font-bold text-indigo-950">{{ $assessments->where('status', 'open')->count() }}</p>
            <p class="mt-1 text-sm text-slate-500">nog open</p>
        </a>

        <a href="{{ route('messages.index') }}" class="rounded-2xl bg-white border border-indigo-100 shadow-sm p-5 hover:border-indigo-400 transition">
            <h2 class="font-semibold text-indigo-950">Berichtenbox</h2>
            <p class="mt-2 text-3xl font-bold text-indigo-950">{{ $unreadMessages }}</p>
            <p class="mt-1 text-sm text-slate-500">ongelezen bericht{{ $unreadMessages === 1 ? '' : 'en' }}</p>
        </a>
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm">
            <div class="border-b border-indigo-100 px-5 py-3 flex items-center justify-between">
                <h2 class="font-semibold text-indigo-950">Recente aangiften</h2>
                <a href="{{ route('tax-returns.index') }}" class="text-sm text-indigo-700 hover:underline">Alles bekijken</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($taxReturns->take(3) as $taxReturn)
                    <li>
                        <a href="{{ route('tax-returns.show', $taxReturn) }}" class="flex items-center justify-between px-5 py-3 hover:bg-indigo-50/50">
                            <span>Aangifte inkomstenbelasting {{ $taxReturn->year }}</span>
                            <x-status-badge :status="$taxReturn->status" />
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-4 text-sm text-slate-500">Geen aangiften gevonden.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-2xl bg-white border border-indigo-100 shadow-sm">
            <div class="border-b border-indigo-100 px-5 py-3 flex items-center justify-between">
                <h2 class="font-semibold text-indigo-950">Laatste berichten</h2>
                <a href="{{ route('messages.index') }}" class="text-sm text-indigo-700 hover:underline">Alles bekijken</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($latestMessages as $message)
                    <li>
                        <a href="{{ route('messages.show', $message) }}" class="flex items-center justify-between px-5 py-3 hover:bg-indigo-50/50">
                            <span class="{{ $message->read_at ? 'text-slate-700' : 'font-semibold text-slate-900' }}">
                                {{ $message->subject }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $message->created_at->format('d-m-Y') }}</span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-4 text-sm text-slate-500">Geen berichten gevonden.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
