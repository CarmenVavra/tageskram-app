@props(['item', 'focus' => false, 'showBadge' => false])
@php($editable = ! $focus)
<li @class([
        'flex items-center gap-0.5 bg-surf pr-3 desk:pr-2',
        'min-h-[60px] cursor-pointer hover:bg-surf2' => ! $focus,
        'min-h-[76px] pl-1' => $focus,
    ])
    @if ($editable) @click="open('item', @js($item->toFormData()))" @endif>
    <x-check-toggle :action="route('shopping.toggle', $item)" :checked="$item->isCompleted()" :label="$item->title" :large="$focus" />
    <div class="flex min-w-0 flex-1 flex-wrap items-center gap-x-2 gap-y-1 py-2">
        @if ($editable)
            <button type="button" class="text-left outline-none focus-visible:underline" @click.stop="open('item', @js($item->toFormData()))"
                    aria-label="„{{ $item->title }}“ bearbeiten">
        @endif
        <span @class([
            'break-words font-medium leading-[1.3]',
            'text-[17px]' => ! $focus,
            'text-[21px]' => $focus,
            'text-ink3 line-through' => $item->isCompleted(),
            'text-ink' => ! $item->isCompleted(),
        ])>{{ $item->title }}</span>
        @if ($editable)
            </button>
        @endif
        @if ($item->quantity)
            <span class="rounded-lg bg-fill px-2 py-0.5 text-sm font-semibold text-ink4">{{ $item->quantity }}</span>
        @endif
        @if ($item->formattedPrice())
            <span class="text-sm font-semibold text-ink2">{{ $item->formattedPrice() }}</span>
        @endif
        @if ($showBadge && $item->store)
            <x-store-badge :store="$item->store" />
        @endif
    </div>
    @if ($editable)
        <div class="hidden items-center desk:flex">
            <button type="button" class="tk-icon-btn" aria-label="„{{ $item->title }}“ bearbeiten" @click.stop="open('item', @js($item->toFormData()))">
                <x-app-icon name="pencil" class="size-5" />
            </button>
            <button type="button" class="tk-icon-btn tk-icon-btn-danger" aria-label="„{{ $item->title }}“ löschen"
                    @click.stop="askDelete(@js(route('shopping.destroy', $item)), 'Artikel löschen?', @js('„'.$item->title.'“ wird von der Einkaufsliste entfernt.'))">
                <x-app-icon name="trash" class="size-5" />
            </button>
        </div>
    @endif
</li>
