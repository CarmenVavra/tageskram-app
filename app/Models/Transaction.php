<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TransactionType;
use App\Models\Concerns\BelongsToUser;
use App\Support\Money;
use Carbon\CarbonInterface;
use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property TransactionType $type
 * @property string $title
 * @property int $amount_cents
 * @property Carbon $booked_at
 * @property string|null $category
 * @property int|null $store_id
 * @property int|null $shopping_item_id
 * @property-read Store|null $store
 * @property-read ShoppingItem|null $shoppingItem
 */
class Transaction extends Model
{
    use BelongsToUser;

    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'amount_cents',
        'booked_at',
        'category',
        'store_id',
        'shopping_item_id',
    ];

    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'amount_cents' => 'integer',
            'booked_at' => 'date',
            'store_id' => 'integer',
            'shopping_item_id' => 'integer',
        ];
    }

    /** @return BelongsTo<Store, $this> */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /** @return BelongsTo<ShoppingItem, $this> */
    public function shoppingItem(): BelongsTo
    {
        return $this->belongsTo(ShoppingItem::class);
    }

    /** @param Builder<Transaction> $query */
    public function scopeIncome(Builder $query): void
    {
        $query->where('type', TransactionType::Income->value);
    }

    /** @param Builder<Transaction> $query */
    public function scopeExpense(Builder $query): void
    {
        $query->where('type', TransactionType::Expense->value);
    }

    /** @param Builder<Transaction> $query */
    public function scopeInMonth(Builder $query, CarbonInterface $month): void
    {
        $query->whereBetween('booked_at', [
            $month->copy()->startOfMonth()->toDateString(),
            $month->copy()->endOfMonth()->toDateString(),
        ]);
    }

    public function isIncome(): bool
    {
        return $this->type === TransactionType::Income;
    }

    /** „+ € 120,00“ bzw. „− € 14,60“ */
    public function signedAmount(): string
    {
        return ($this->isIncome() ? '+ ' : '− ').Money::format($this->amount_cents);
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
            'type' => $this->type->value,
            'title' => $this->title,
            'amount' => Money::input($this->amount_cents),
            'booked_at' => $this->booked_at->format('Y-m-d'),
            'category' => $this->category ?? '',
            'store_id' => $this->store_id ? (string) $this->store_id : '',
        ];
    }
}
