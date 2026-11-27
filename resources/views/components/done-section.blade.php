@props(['count', 'id'])
{{-- Einklappbarer Bereich „Erledigt“ (Standard: zu) --}}
<section x-data="{ openDone: false }" aria-labelledby="{{ $id }}-heading">
    <h2 id="{{ $id }}-heading">
        <button type="button" @click="openDone = !openDone" :aria-expanded="openDone.toString()" aria-expanded="false" aria-controls="{{ $id }}"
                class="flex h-11 items-center gap-2 rounded-lg px-1 outline-none focus-visible:ring-3 focus-visible:ring-pri-t">
            <x-app-icon name="chevD" class="size-[18px] text-ink2 transition-transform duration-200" ::class="openDone ? '' : '-rotate-90'" />
            <span class="text-[13px] font-bold tracking-[.07em] text-ink uppercase">Erledigt</span>
            <span class="rounded-full bg-blue-t px-2 py-0.5 text-[13px] font-bold text-blue-d">{{ $count }}</span>
        </button>
    </h2>
    <div id="{{ $id }}" x-show="openDone" x-cloak class="mt-2.5">
        {{ $slot }}
    </div>
</section>
