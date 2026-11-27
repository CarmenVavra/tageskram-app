<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Store>
 */
class StoreFactory extends Factory
{
    protected $model = Store::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'color' => (string) fake()->randomElement(config('tageskram.store_hues')),
            'sort_order' => 0,
        ];
    }
}
