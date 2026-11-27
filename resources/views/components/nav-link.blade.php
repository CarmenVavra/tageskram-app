@props(['href', 'icon', 'active' => false, 'badge' => null])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   @class([
       'flex h-12 items-center gap-3 rounded-xl px-3 text-base font-semibold outline-none hover:brightness-[.96] focus-visible:ring-3 focus-visible:ring-pri-t',
       'bg-pri-t text-pri-d' => $active,
       'text-ink4 hover:bg-surf2' => ! $active,
   ])>
    <x-app-icon :name="$icon" class="size-[22px]" />
    <span class="flex-1">{{ $slot }}</span>
    @if ($badge)
        <span @class([
            'min-w-6 rounded-full px-2 py-0.5 text-center text-[13px] font-bold',
            'bg-pri text-white' => $active,
            'bg-fill text-ink4' => ! $active,
        ])>{{ $badge }}<span class="sr-only"> offen</span></span>
    @endif
</a>
