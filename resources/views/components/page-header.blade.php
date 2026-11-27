@props(['title', 'subtitle' => null])
<header class="flex flex-wrap items-start justify-between gap-4">
    <div class="min-w-0">
        <h1 class="font-display text-[30px] leading-[1.1] font-bold tracking-[-0.025em] text-ink desk:text-4xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1.5 text-base text-ink2">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2.5">{{ $actions }}</div>
    @endisset
</header>
