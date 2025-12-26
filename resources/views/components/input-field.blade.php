@props([
    'label',
    'name',
    'id' => null,
    'type' => 'text',
    'value' => null,
    'options' => [],
])

@php
    $id = $id ?? $name;
@endphp

<div>
    <label for="{{ $id }}" class="block text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">
        {{ $label }}
    </label>    
    
    @if ($type === 'select')
        <select
            id="{{ $id }}"
            name="{{ $name }}"
            {{ $attributes }}
        >
            @foreach ($options as $optionValue => $optionLabel)
                <option
                    value="{{ $optionValue }}"
                    @selected(old($name, $value) == $optionValue)
                >
                    {{ $optionLabel }}
                </option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            {{ $attributes }}
        >{{ old($name, $value) }}</textarea>
    @elseif ($type === 'file')
        <input 
            type="file" 
            id="{{ $id }}" 
            name="{{ $name }}" 
            {{ $attributes }}
        >
    @else
        <input
            type="{{ $type }}"
            id="{{ $id }}"
            name="{{ $name }}"

            @if ($type !== 'password')
                value="{{ old($name, $value) }}"
            @endif

            {{ $attributes }}
        >
    @endif

    @error($name)
        <p class="text-amber-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
