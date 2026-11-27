<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use App\Support\Money;
use Database\Factories\ShoppingItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property int|null $store_id
 * @property string|null $quantity
 * @property int|null $price_cents
 * @property Carbon|null $completed_at
 * @property Carbon|null $booked_at
 * @property-read Store|null $store
 */
class ShoppingItem extends Model
{
    use BelongsToUser;

    /** @use HasFactory<ShoppingItemFactory> */
    use HasFactory;

    public const FILTER_ALL = 'all';

    public const FILTER_NONE = 'none';

    protected $fillable = [
        'title',
        'store_id',
        'quantity',
        'price_cents',
        'completed_at',
        'booked_at',
    ];

    protected function casts(): array
    {
        return [
            'store_id' => 'integer',
            'price_cents' => 'integer',
            'completed_at' => 'datetime',
            'booked_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Store, $this> */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /** @return HasMany<Transaction, $this> */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /** @param Builder<ShoppingItem> $query */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('completed_at');
    }

    /** @param Builder<ShoppingItem> $query */
    public function scopeCompleted(Builder $query): void
    {
        $query->whereNotNull('completed_at');
    }

    /**
     * Noch nicht als Ausgabe verbuchte Artikel (verbuchte verschwinden aus der Liste).
     *
     * @param  Builder<ShoppingItem>  $query
     */
    public function scopeUnbooked(Builder $query): void
    {
        $query->whereNull('booked_at');
    }

    /**
     * Filter: 'all' | 'none' | Store-ID.
     *
     * @param  Builder<ShoppingItem>  $query
     */
    public function scopeForFilter(Builder $query, string $filter): void
    {
        if ($filter === self::FILTER_NONE) {
            $query->whereNull('store_id');
        } elseif ($filter !== self::FILTER_ALL) {
            $query->where('store_id', (int) $filter);
        }
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    public function toggle(): void
    {
        $this->completed_at = $this->isCompleted() ? null : now();
        $this->save();
    }

    public function formattedPrice(): ?string
    {
        return $this->price_cents ? Money::format($this->price_cents) : null;
    }

    /**
     * Daten für das Bearbeiten-Modal (Alpine).
     *
     * @return array<string, mixed>
     */
    public function toFormData(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'store_id' => $this->store_id ? (string) $this->store_id : '',
            'quantity' => $this->quantity ?? '',
            'price' => Money::input($this->price_cents),
            'completed' => $this->isCompleted() ? '1' : '0',
        ];
    }
}
