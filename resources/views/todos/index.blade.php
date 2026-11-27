@extends('layouts.app')

@section('title', 'Todos')
@section('fab', "open('todo')")
@section('fabLabel', 'Neues Todo')

@section('content')
    <x-page-header title="Todos"
                   :subtitle="$openCount === 0 && $completed->isNotEmpty() ? 'Alles erledigt' : $openCount.' offen · '.$completed->count().' erledigt'">
        <x-slot:actions>
            <button type="button" class="tk-btn tk-btn-primary hidden desk:inline-flex" @click="open('todo')">
                <x-app-icon name="plus" class="size-5" /> Neues Todo
            </button>
        </x-slot:actions>
    </x-page-header>

    @php
        $groupStyles = [
            'overdue' => ['bg-neg', 'text-neg-d'],
            'today' => ['bg-pri', 'text-pri-d'],
            'upcoming' => ['bg-malve', 'text-ink'],
            'unscheduled' => ['bg-dotn', 'text-ink'],
        ];
    @endphp

    @forelse ($groups as $group => $todos)
        <section aria-labelledby="group-{{ $group }}">
            <x-group-header id="group-{{ $group }}" :label="$groupLabels[$group]" :count="$todos->count()"
                            :dot="$groupStyles[$group][0]" :text="$groupStyles[$group][1]" />
            <ul class="tk-list" role="list">
                @foreach ($todos as $todo)
                    <x-todo-row :todo="$todo" />
                @endforeach
            </ul>
        </section>
    @empty
        <x-empty-state>
            {{ $completed->isNotEmpty() ? 'Alles erledigt. Schön, dass du so viel geschafft hast.' : 'Noch keine Todos. Lege dein erstes an.' }}
        </x-empty-state>
    @endforelse

    @if ($completed->isNotEmpty())
        <x-done-section :count="$completed->count()" id="done-todos">
            <ul class="tk-list" role="list">
                @foreach ($completed as $todo)
                    <x-todo-row :todo="$todo" />
                @endforeach
            </ul>
        </x-done-section>
    @endif
@endsection
