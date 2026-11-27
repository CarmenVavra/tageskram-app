<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Todo;

class UpdateTodoRequest extends StoreTodoRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return parent::rules() + [
            'completed' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function todoAttributes(): array
    {
        $attributes = parent::todoAttributes();

        if ($this->has('completed')) {
            /** @var Todo $todo */
            $todo = $this->route('todo');
            $completed = $this->boolean('completed');
            $attributes['completed_at'] = $completed ? ($todo->completed_at ?? now()) : null;
        }

        return $attributes;
    }
}
