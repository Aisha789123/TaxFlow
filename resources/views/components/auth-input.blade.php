@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'autocomplete' => null,
    'hint' => null,
    'autofocus' => false,
])

@php
    $hasError = $errors->has($name);
    $hintId = $hint ? $name.'-hint' : null;
    $errorId = $hasError ? $name.'-error' : null;
    $describedBy = implode(' ', array_filter([$hintId, $errorId]));
@endphp

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" required
        @if (! is_null($value)) value="{{ $value }}" @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($autofocus) autofocus @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        @class([
            'mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20',
            'border-red-400' => $hasError,
            'border-slate-300' => ! $hasError,
        ])>

    @if ($hint)
        <p id="{{ $hintId }}" class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif

    @if ($hasError)
        <p id="{{ $errorId }}" class="mt-1 text-sm text-red-700">{{ $errors->first($name) }}</p>
    @endif
</div>
