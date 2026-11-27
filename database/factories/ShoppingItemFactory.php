<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ShoppingItem;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShoppingItem>
 */
class ShoppingItemFactory extends Factory
{
    protected $model = ShoppingItem::class;

    public function definition(): array
    {
        return [
            'title' => fake()->randomElement(['Milch 1,5 %', 'Bio-Eier', 'Bauernbrot', 'Paradeiser', 'Topfen', 'Kaffee', 'Nudeln']),
            'store_id' => null,
            'quantity' => fake()->optional()->randomElement(['2x', '500 g', '1 Packung', '10 Stück']),
            'price_cents' => null,
            'completed_at' => null,
            'booked_at' => null,
        ];
    }

    public function forStore(?Store $store = null): static
    {
        return $this->state(fn (): array => ['store_id' => $store?->id ?? Store::factory()]);
    }

    public function completed(): static
    {
        return $this->state(fn (): array => ['completed_at' => now()]);
    }

    public function priced(int $cents): static
    {
        return $this->state(fn (): array => ['price_cents' => $cents]);
    }
}
