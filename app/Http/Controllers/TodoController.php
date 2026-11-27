<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function index(): View
    {
        $groups = Todo::groupOpen(Todo::open()->get());
        $completed = Todo::completed()->latest('completed_at')->get();
        $openCount = $groups->sum(fn ($items): int => $items->count());
        $groupLabels = Todo::GROUP_LABELS;

        return view('todos.index', compact('groups', 'completed', 'openCount', 'groupLabels'));
    }

    public function store(StoreTodoRequest $request): RedirectResponse
    {
        Todo::create($request->todoAttributes());

        return back()->with('toast', ['message' => 'Todo hinzugefügt']);
    }

    public function update(UpdateTodoRequest $request, Todo $todo): RedirectResponse
    {
        $todo->update($request->todoAttributes());

        return back()->with('toast', ['message' => 'Todo gespeichert']);
    }

    public function toggle(Todo $todo): RedirectResponse
    {
        $todo->toggle();

        return back();
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();

        return back()->with('toast', ['message' => 'Gelöscht']);
    }
}
