@props(['name'])
@error($name)
    <p id="{{ $name }}-error" class="mt-1.5 text-sm font-semibold text-neg-d" role="alert">{{ $message }}</p>
@enderror
