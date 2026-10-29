@extends('layouts.app')

@section('content')
    <a href="{{ route('messages.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; Terug naar berichten</a>

    <div class="mt-6 rounded-2xl border border-indigo-100 bg-white shadow-sm p-6 max-w-2xl">
        <h1 class="text-xl font-extrabold text-indigo-950">{{ $message->subject }}</h1>
        <p class="mt-1 text-xs text-slate-400">{{ $message->created_at->format('d-m-Y H:i') }}</p>

        <div class="mt-4 whitespace-pre-line text-slate-700 leading-relaxed">{{ $message->body }}</div>
    </div>
@endsection
