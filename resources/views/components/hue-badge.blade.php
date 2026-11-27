@props(['hue' => 200, 'label'])
<span {{ $attributes->merge(['class' => 'hue-badge inline-flex h-[26px] flex-none items-center gap-1.5 whitespace-nowrap rounded-[13px] px-2.5 text-[13px] font-semibold']) }}
      style="--h: {{ (int) $hue }}">
    <span class="hue-dot size-2 flex-none rounded-full" aria-hidden="true"></span>{{ $label }}
</span>
