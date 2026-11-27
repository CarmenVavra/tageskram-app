@props(['name', 'title' => null, 'xtitle' => null, 'width' => 'desk:max-w-[500px]'])
{{-- Eigenes Modal (Desktop zentriert, mobil Bottom-Sheet). Overlay-Klick und Esc schließen. --}}
<div x-cloak x-show="modal === '{{ $name }}'" data-modal="{{ $name }}"
     class="fixed inset-0 z-50 flex items-end justify-center bg-overlay desk:items-center desk:p-6"
     @click.self="close()">
    <div role="dialog" aria-modal="true" @if ($title || $xtitle) aria-labelledby="modal-title-{{ $name }}" @endif
         {{ $attributes->merge(['class' => "relative flex max-h-[92vh] w-full flex-col overflow-y-auto rounded-t-[26px] border border-line bg-surf shadow-dialog desk:max-h-[calc(100vh-48px)] desk:rounded-[22px] $width"]) }}>
        <div class="flex justify-center pt-2.5 desk:hidden" aria-hidden="true">
            <span class="h-1 w-10 rounded-sm bg-grab"></span>
        </div>
        @if ($title || $xtitle)
            <div class="flex items-center justify-between gap-3 px-6 pt-4 desk:pt-5">
                <h2 id="modal-title-{{ $name }}" class="font-display text-2xl font-bold text-ink"
                    @if ($xtitle) x-text="{{ $xtitle }}" @endif>{{ $title }}</h2>
                <button type="button" class="tk-icon-btn size-11" @click="close()" aria-label="Schließen">
                    <x-app-icon name="x" class="size-5" />
                </button>
            </div>
        @endif
        {{ $slot }}
    </div>
</div>
