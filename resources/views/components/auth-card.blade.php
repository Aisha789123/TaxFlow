@props(['title', 'intro', 'fields' => ['name', 'email', 'password', 'password_confirmation']])

@php
    // Field errors are shown next to the field (see auth-input); only the other errors are repeated here.
    $fieldErrorCount = count(array_intersect($fields, $errors->keys()));
    $generalErrors = collect($errors->getMessages())->except($fields)->flatten();
@endphp

{{-- Shared layout for the account pages: one container with an information panel (45%) and the form (55%) on large screens. --}}
<div class="mx-auto grid w-full max-w-6xl overflow-hidden rounded-3xl bg-white shadow-xl shadow-indigo-950/10 ring-1 ring-indigo-100 lg:grid-cols-20">
    {{-- On mobile the form comes first, so the panel is placed below it. --}}
    <aside class="order-last flex flex-col bg-indigo-950 px-6 py-8 text-white sm:px-10 lg:order-first lg:col-span-9 lg:p-10">
        <h2 class="text-xl font-extrabold sm:text-2xl">Uw toeslagen op één plek</h2>

        <ul class="mt-5 space-y-3 text-sm text-indigo-100">
            @foreach ([
                'Toeslagen eenvoudig online aanvragen',
                'De status van uw aanvragen volgen',
                'Uw gegevens zelf actueel houden',
            ] as $point)
                <li class="flex gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>
                    <span>{{ $point }}</span>
                </li>
            @endforeach
        </ul>

        {{-- Decorative photo, only shown on large screens. --}}
        <img src="{{ asset('images/homepage/consulting.jpg') }}" alt=""
             class="mt-8 hidden h-48 w-full rounded-2xl object-cover opacity-90 lg:block">

        <p class="mt-6 text-xs text-indigo-300 lg:mt-auto lg:pt-6">Schoolproject &mdash; alle gegevens zijn fictief.</p>
    </aside>

    <div class="flex items-center px-6 py-10 sm:px-10 lg:col-span-11 lg:px-16 lg:py-14">
        <div class="mx-auto w-full max-w-sm">
            <h1 class="text-2xl font-extrabold text-indigo-950">{{ $title }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $intro }}</p>

            @if ($errors->any())
                <div role="alert" class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($generalErrors as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                    @if ($fieldErrorCount === 1)
                        <p>Controleer het gemarkeerde veld.</p>
                    @elseif ($fieldErrorCount > 1)
                        <p>Controleer de gemarkeerde velden.</p>
                    @endif
                </div>
            @endif

            {{ $slot }}

            @isset($links)
                <div class="mt-6 border-t border-slate-100 pt-6 text-center text-sm text-slate-500">
                    {{ $links }}
                </div>
            @endisset
        </div>
    </div>
</div>
