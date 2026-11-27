@props(['todo', 'actions' => true])
@php
    $group = $todo->group;
    $chipClass = match ($group) {
        \App\Models\Todo::GROUP_OVERDUE => 'bg-neg-t text-neg-d',
        \App\Models\Todo::GROUP_TODAY => 'bg-pri-t text-pri-d',
        default => 'bg-fill text-ink4',
    };
    $when = $todo->when_label;
@endphp
<li class="group/row flex min-h-[60px] cursor-pointer items-center gap-0.5 bg-surf pr-3 hover:bg-surf2 desk:pr-2"
    @click="open('todo', @js($todo->toFormData()))">
    <x-check-toggle :action="route('todos.toggle', $todo)" :checked="$todo->isCompleted()" :label="$todo->title" />
    <div class="min-w-0 flex-1 py-2">
        <button type="button" class="block text-left outline-none focus-visible:underline" @click.stop="open('todo', @js($todo->toFormData()))"
                aria-label="„{{ $todo->title }}“ bearbeiten">
            <span @class([
                'block text-[17px] leading-[1.3] font-medium break-words',
                'text-ink3 line-through' => $todo->isCompleted(),
                'text-ink' => ! $todo->isCompleted(),
            ])>{{ $todo->title }}</span>
        </button>
        @if ($when !== '')
            <span class="mt-0.5 inline-block rounded-lg px-2 py-0.5 text-[13px] font-semibold {{ $chipClass }}">{{ $when }}</span>
        @endif
    </div>
    @if ($actions)
        <div class="hidden items-center desk:flex">
            <button type="button" class="tk-icon-btn" aria-label="„{{ $todo->title }}“ bearbeiten" @click.stop="open('todo', @js($todo->toFormData()))">
                <x-app-icon name="pencil" class="size-5" />
            </button>
            <button type="button" class="tk-icon-btn tk-icon-btn-danger" aria-label="„{{ $todo->title }}“ löschen"
                    @click.stop="askDelete(@js(route('todos.destroy', $todo)), 'Todo löschen?', @js('„'.$todo->title.'“ wird dauerhaft gelöscht.'))">
                <x-app-icon name="trash" class="size-5" />
            </button>
        </div>
    @endif
</li>
