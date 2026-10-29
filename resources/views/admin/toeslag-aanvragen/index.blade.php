@extends('layouts.app', ['title' => 'Aanvragen'])

@php
    // Both review forms look the same; only these settings differ, so the form is written once below.
    $reviewActions = [
        'approve' => [
            'label' => 'Goedkeuren',
            'note' => 'Toelichting (optioneel)',
            'required' => false,
            'confirm' => 'Weet u zeker dat u deze aanvraag wilt goedkeuren?',
            'button' => 'border-indigo-950 font-semibold text-indigo-950 hover:bg-indigo-950 hover:text-white',
        ],
        'reject' => [
            'label' => 'Afwijzen',
            'note' => 'Reden van afwijzing (verplicht)',
            'required' => true,
            'confirm' => 'Weet u zeker dat u deze aanvraag wilt afwijzen?',
            'button' => 'border-red-200 font-medium text-red-600 hover:bg-red-50',
        ],
    ];
@endphp

@section('content')
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-indigo-950">Aanvragen</h1>
            <p class="mt-1 text-slate-600">Beoordeel toeslagaanvragen. Aanvragen in behandeling staan bovenaan.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-indigo-700 hover:underline">
            &larr; Naar beheeroverzicht
        </a>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="mt-6 rounded-2xl bg-white border border-indigo-100 shadow-sm divide-y divide-slate-100">
        @forelse ($applications as $aanvraag)
            <div class="p-5 grid gap-5 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="font-semibold text-indigo-950">{{ $aanvraag->typeLabel() }}</h2>
                        <x-status-badge :status="$aanvraag->status" />
                    </div>
                    <p class="mt-1 text-sm text-slate-700">
                        <span class="font-medium">{{ $aanvraag->user->name }}</span>
                        <span class="text-slate-500">&middot; {{ $aanvraag->user->email }}</span>
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Ingediend op {{ $aanvraag->created_at->format('d-m-Y') }}
                        @if ($aanvraag->beoordeeld_op)
                            &middot; Beoordeeld op {{ $aanvraag->beoordeeld_op->format('d-m-Y H:i') }}
                        @endif
                    </p>

                    @if (! empty($aanvraag->details))
                        <dl class="mt-3 grid grid-cols-2 gap-x-6 gap-y-1 text-sm max-w-md">
                            @foreach ($aanvraag->details as $key => $value)
                                <dt class="text-slate-500">{{ ucfirst(str_replace('_', ' ', $key)) }}</dt>
                                {{-- A list is shown comma separated and an empty value as a dash, so the page never breaks. --}}
                                <dd class="font-medium text-slate-800">{{ is_array($value) ? implode(', ', Arr::flatten($value)) : (filled($value) ? $value : '–') }}</dd>
                            @endforeach
                        </dl>
                    @endif

                    @if ($aanvraag->toelichting)
                        <p class="mt-3 text-sm text-slate-600 italic">&ldquo;{{ $aanvraag->toelichting }}&rdquo;</p>
                    @endif

                    @if ($aanvraag->admin_notitie)
                        <p class="mt-3 text-sm text-slate-700 rounded-lg bg-slate-50 border border-slate-200 px-3 py-2">
                            <span class="font-semibold">Toelichting beoordeling:</span> {{ $aanvraag->admin_notitie }}
                        </p>
                    @endif
                </div>

                <div>
                    @if (! $aanvraag->isPending())
                        <p class="text-xs text-slate-400 lg:text-right">Afgehandeld</p>
                    @elseif ($aanvraag->user->is(auth()->user()))
                        <p class="text-xs text-slate-400 lg:text-right">Eigen aanvraag &ndash; een andere beheerder moet deze beoordelen.</p>
                    @else
                        <div class="space-y-4">
                            @foreach ($reviewActions as $action => $settings)
                                <form method="POST" action="{{ route("admin.applications.{$action}", $aanvraag) }}"
                                    data-confirm="{{ $settings['confirm'] }}" class="space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="{{ $action }}-notitie-{{ $aanvraag->id }}" class="block text-sm font-medium text-slate-700">
                                        {{ $settings['note'] }}
                                    </label>
                                    <textarea id="{{ $action }}-notitie-{{ $aanvraag->id }}" name="admin_notitie" rows="2" maxlength="1000"
                                        @required($settings['required'])
                                        class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-600 focus:ring-indigo-600"></textarea>
                                    <button type="submit" class="w-full rounded-full border px-4 py-1.5 text-sm transition {{ $settings['button'] }}">
                                        {{ $settings['label'] }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8 text-center">
                <p class="text-slate-500">Er zijn nog geen toeslagaanvragen ingediend.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $applications->links() }}
    </div>
@endsection
