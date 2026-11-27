<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\TransactionType;
use App\Models\ShoppingItem;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

/**
 * Budget-Brücke: verbucht erledigte Einkaufsartikel als Ausgabe.
 */
class BookShoppingItemsAction
{
    /**
     * @param  list<int>  $itemIds
     * @param  array{amount_cents: int, title?: string|null, store_id?: int|null, category?: string|null, booked_at: string}  $data
     */
    public function execute(array $itemIds, array $data): Transaction
    {
        return DB::transaction(function () use ($itemIds, $data): Transaction {
            $items = ShoppingItem::query()
                ->whereIn('id', $itemIds)
                ->unbooked()
                ->lockForUpdate()
                ->get();

            $transaction = Transaction::create([
                'type' => TransactionType::Expense,
                'title' => trim((string) ($data['title'] ?? '')) ?: 'Einkauf',
                'amount_cents' => $data['amount_cents'],
                'booked_at' => $data['booked_at'],
                'category' => $data['category'] ?? 'Lebensmittel',
                'store_id' => $data['store_id'] ?? null,
                'shopping_item_id' => $items->count() === 1 ? $items->first()->id : null,
            ]);

            $now = now();

            foreach ($items as $item) {
                $item->forceFill([
                    'booked_at' => $now,
                    'completed_at' => $item->completed_at ?? $now,
                ])->save();
            }

            return $transaction;
        });
    }
}
