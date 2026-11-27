@props(['name', 'label', 'autocomplete' => 'current-password', 'autofocus' => false, 'hint' => null])
@php($id = 'field-'.str_replace('_', '-', $name))
{{-- Passwortfeld mit „Anzeigen“-Schalter --}}
<div x-data="{ show: false }">
    <label for="{{ $id }}" class="tk-label">{{ $label }}</label>
    <div class="relative">
        <input id="{{ $id }}" name="{{ $name }}" :type="show ? 'text' : 'password'" type="password" required
               autocomplete="{{ $autocomplete }}" @if ($autofocus) autofocus @endif
               @class(['tk-field pr-14', 'tk-field-error' => $errors->has($name)])
               @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @elseif ($hint) aria-describedby="{{ $id }}-hint" @endif>
        <button type="button" class="absolute inset-y-0 right-1 my-auto flex h-10 items-center rounded-lg px-2.5 text-sm font-semibold text-pri-txt outline-none hover:bg-fill focus-visible:ring-3 focus-visible:ring-pri-t"
                @click="show = !show" :aria-pressed="show.toString()" aria-pressed="false" aria-controls="{{ $id }}"
                x-text="show ? 'Verbergen' : 'Anzeigen'">Anzeigen</button>
    </div>
    @if ($hint && ! $errors->has($name))
        <p id="{{ $id }}-hint" class="mt-1.5 text-sm text-ink2">{{ $hint }}</p>
    @endif
    <x-field-error :name="$name" />
</div>
