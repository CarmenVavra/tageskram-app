@props(['href', 'icon', 'active' => false])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   @class([
       'flex flex-1 flex-col items-center justify-center gap-1 text-xs font-semibold outline-none focus-visible:ring-3 focus-visible:ring-pri-t',
       'text-pri-txt' => $active,
       'text-ink2' => ! $active,
   ])>
    <span @class(['flex h-8 w-[60px] items-center justify-center rounded-full', 'bg-pri-t' => $active])>
        <x-app-icon :name="$icon" class="size-[22px]" />
    </span>
    {{ $slot }}
</a>
