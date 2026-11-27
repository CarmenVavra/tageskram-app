@props(['label', 'count' => null, 'dot' => 'bg-dotn', 'text' => 'text-ink'])
<h2 {{ $attributes->merge(['class' => 'mb-2.5 flex items-center gap-2 px-1']) }}>
    <span class="size-2 flex-none rounded-full {{ $dot }}" aria-hidden="true"></span>
    <span class="text-[13px] font-bold tracking-[.07em] uppercase {{ $text }}">{{ $label }}</span>
    @if ($count !== null)
        <span class="text-sm font-semibold text-ink2">{{ $count }}</span>
    @endif
</h2>
