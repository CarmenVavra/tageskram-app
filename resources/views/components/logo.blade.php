@props(['size' => 'md'])
@php($big = $size === 'md')
<a href="{{ route('dashboard') }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 rounded-xl outline-none focus-visible:ring-3 focus-visible:ring-pri-t']) }}
   aria-label="Tageskram – zur Übersicht">
    <span @class(['relative flex flex-none items-center justify-center rounded-[11px] bg-pri text-white', 'size-9' => $big, 'size-8' => ! $big])>
        <x-app-icon name="check" :stroke="3" @class(['size-5' => $big, 'size-[18px]' => ! $big]) />
        <span class="absolute -right-1 -bottom-1 size-3 rounded-full border-2 border-surf bg-blue"></span>
    </span>
    <span @class(['font-display font-bold tracking-[-0.01em] text-ink', 'text-[23px]' => $big, 'text-[21px]' => ! $big])>Tageskram</span>
</a>
