<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'type' => TransactionType::Expense,
            'title' => fake()->randomElement(['Wocheneinkauf', 'Tanken', 'Apotheke', 'Kinokarten']),
            'amount_cents' => fake()->numberBetween(100, 20000),
            'booked_at' => now()->toDateString(),
            'category' => 'Sonstiges',
            'store_id' => null,
            'shopping_item_id' => null,
        ];
    }

    public function income(): static
    {
        return $this->state(fn (): array => [
            'type' => TransactionType::Income,
            'title' => 'Gehalt',
            'category' => 'Gehalt',
        ]);
    }

    public function expense(): static
    {
        return $this->state(fn (): array => ['type' => TransactionType::Expense]);
    }
}
