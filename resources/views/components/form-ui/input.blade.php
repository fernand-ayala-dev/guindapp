@props(['id', 'model', 'type' => 'text'])

<input
    id="{{ $id }}"
    type="{{ $type }}"
    wire:model="{{ $model }}"
    {{ $attributes->merge([
        'class' => 'mt-1 w-full rounded-lg border border-gray-300 bg-gray-700
px-3 py-2 text-sm shadow-sm
focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-0'
    ]) }}
>

@error($model)
    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
@enderror
