<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Todo>
 */
class TodoFactory extends Factory
{
    protected $model = Todo::class;

    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                'Zahnarzttermin vereinbaren',
                'Paket bei der Post abholen',
                'Mama anrufen',
                'Steuerunterlagen sortieren',
                'Balkonpflanzen umtopfen',
                'Fahrradreifen aufpumpen',
                'Auto zum Pickerl-Check bringen',
            ]),
            'starts_at' => null,
            'start_has_time' => false,
            'due_at' => null,
            'due_has_time' => false,
            'completed_at' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (): array => ['completed_at' => now()]);
    }

    public function dueToday(?string $time = null): static
    {
        return $this->state(fn (): array => [
            'due_at' => $time ? now()->setTimeFromTimeString($time) : now()->startOfDay(),
            'due_has_time' => $time !== null,
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (): array => [
            'due_at' => now()->subDays(2)->startOfDay(),
            'due_has_time' => false,
        ]);
    }

    public function upcoming(): static
    {
        return $this->state(fn (): array => [
            'due_at' => now()->addDays(5)->startOfDay(),
            'due_has_time' => false,
        ]);
    }
}
