@props(['name', 'stroke' => 2])
<svg {{ $attributes->merge(['class' => 'size-6 flex-none']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    <path d="{{ \App\Support\Icons::path($name) }}"/>
</svg>
