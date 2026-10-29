@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-extrabold text-indigo-950">Berichtenbox</h1>
    <p class="mt-1 text-slate-600">Digitale berichten over uw aangiften en aanslagen.</p>

    <div class="mt-6 overflow-hidden rounded-2xl border border-indigo-100 bg-white shadow-sm divide-y divide-slate-100">
        @forelse ($messages as $message)
            <a href="{{ route('messages.show', $message) }}" class="flex items-center justify-between px-5 py-4 hover:bg-indigo-50/50">
                <div>
                    @unless ($message->read_at)
                        <span class="mr-2 inline-block h-2 w-2 rounded-full bg-teal-500 align-middle"></span>
                    @endunless
                    <span class="{{ $message->read_at ? 'text-slate-700' : 'font-semibold text-slate-900' }}">
                        {{ $message->subject }}
                    </span>
                </div>
                <span class="text-xs text-slate-400 shrink-0">{{ $message->created_at->format('d-m-Y') }}</span>
            </a>
        @empty
            <div class="px-5 py-6 text-center text-slate-500">Geen berichten gevonden.</div>
        @endforelse
    </div>
@endsection
