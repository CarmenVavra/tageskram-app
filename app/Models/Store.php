<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Database\Factories\StoreFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property string|null $color
 * @property int $sort_order
 * @property-read int $hue
 */
class Store extends Model
{
    use BelongsToUser;

    /** @use HasFactory<StoreFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'color',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /** @return HasMany<ShoppingItem, $this> */
    public function shoppingItems(): HasMany
    {
        return $this->hasMany(ShoppingItem::class);
    }

    /** @return HasMany<Transaction, $this> */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /** @param Builder<Store> $query */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * OKLCH-Hue für das Badge (wird in `color` gespeichert).
     *
     * @return Attribute<int, never>
     */
    protected function hue(): Attribute
    {
        return Attribute::get(fn (): int => is_numeric($this->color)
            ? (int) $this->color
            : (int) config('tageskram.default_store_hue'));
    }

    public function isDrugstore(): bool
    {
        return in_array(mb_strtolower($this->name), config('tageskram.drugstore_names'), true);
    }
}
