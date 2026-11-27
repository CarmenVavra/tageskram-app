<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ShoppingItem;
use App\Models\Store;
use App\Support\Money;
use Illuminate\Support\Collection;

/**
 * Bereitet die Einkaufsliste (Filter, Gruppen, Verbuchen-Leiste) auf.
 */
class ShoppingListService
{
    /**
     * Gültiger Filterwert: 'all' | 'none' | existierende Store-ID.
     */
    public function resolveFilter(mixed $value): string
    {
        if ($value === ShoppingItem::FILTER_NONE) {
            return ShoppingItem::FILTER_NONE;
        }

        if (is_string($value) && ctype_digit($value) && Store::whereKey((int) $value)->exists()) {
            return $value;
        }

        return ShoppingItem::FILTER_ALL;
    }

    /**
     * @return array<string, mixed>
     */
    public function build(string $filter): array
    {
        /** @var Collection<int, ShoppingItem> $all */
        $all = ShoppingItem::query()
            ->with('store')
            ->unbooked()
            ->orderBy('id')
            ->get();

        $stores = Store::ordered()->get();
        $open = $all->filter(fn (ShoppingItem $i): bool => ! $i->isCompleted());
        $inFilter = $all->filter(fn (ShoppingItem $i): bool => $this->matches($i, $filter));
        $openInFilter = $inFilter->filter(fn (ShoppingItem $i): bool => ! $i->isCompleted())->values();
        $doneInFilter = $inFilter->filter(fn (ShoppingItem $i): bool => $i->isCompleted())
            ->sortByDesc('completed_at')->values();

        $chips = collect([['value' => ShoppingItem::FILTER_ALL, 'label' => 'Alle', 'store' => null, 'count' => $open->count()]])
            ->concat($stores->map(fn (Store $s): array => [
                'value' => (string) $s->id,
                'label' => $s->name,
                'store' => $s,
                'count' => $open->where('store_id', $s->id)->count(),
            ]));

        if ($all->whereNull('store_id')->isNotEmpty() || $filter === ShoppingItem::FILTER_NONE) {
            $chips->push(['value' => ShoppingItem::FILTER_NONE, 'label' => 'Ohne Geschäft', 'store' => null, 'count' => $open->whereNull('store_id')->count()]);
        }

        return [
            'stores' => $stores,
            'chips' => $chips,
            'openCount' => $open->count(),
            'doneCount' => $all->count() - $open->count(),
            'openItems' => $openInFilter,
            'groups' => $filter === ShoppingItem::FILTER_ALL ? $this->groupByStore($openInFilter, $stores) : null,
            'doneItems' => $doneInFilter,
            'filterStore' => ctype_digit($filter) ? $stores->firstWhere('id', (int) $filter) : null,
            'focusTotal' => $inFilter->count(),
            'focusDone' => $doneInFilter->count(),
            'booking' => $this->bookingDefaults($doneInFilter),
        ];
    }

    private function matches(ShoppingItem $item, string $filter): bool
    {
        return match ($filter) {
            ShoppingItem::FILTER_ALL => true,
            ShoppingItem::FILTER_NONE => $item->store_id === null,
            default => $item->store_id === (int) $filter,
        };
    }

    /**
     * Offene Artikel je Geschäft (Reihenfolge wie Geschäfte, „Ohne Geschäft“ zuletzt).
     *
     * @param  Collection<int, ShoppingItem>  $items
     * @param  Collection<int, Store>  $stores
     * @return list<array{store: Store|null, items: Collection<int, ShoppingItem>}>
     */
    private function groupByStore(Collection $items, Collection $stores): array
    {
        $groups = [];

        foreach ($stores as $store) {
            $storeItems = $items->where('store_id', $store->id)->values();

            if ($storeItems->isNotEmpty()) {
                $groups[] = ['store' => $store, 'items' => $storeItems];
            }
        }

        $without = $items->whereNull('store_id')->values();

        if ($without->isNotEmpty()) {
            $groups[] = ['store' => null, 'items' => $without];
        }

        return $groups;
    }

    /**
     * Vorbelegung für das Modal „Einkauf verbuchen“.
     *
     * @param  Collection<int, ShoppingItem>  $done
     * @return array<string, mixed>|null
     */
    private function bookingDefaults(Collection $done): ?array
    {
        if ($done->isEmpty()) {
            return null;
        }

        $sum = (int) $done->sum(fn (ShoppingItem $i): int => (int) $i->price_cents);
        $storeIds = $done->pluck('store_id')->unique()->values();
        /** @var Store|null $store */
        $store = $storeIds->count() === 1 && $storeIds->first() !== null ? $done->first()->store : null;

        return [
            'ids' => $done->pluck('id')->all(),
            'count' => $done->count(),
            'names' => $done->pluck('title')->implode(', '),
            'sum_cents' => $sum,
            'sum_label' => $sum > 0 ? 'Beträge zusammen: '.Money::format($sum) : 'Kassenbetrag beim Verbuchen eintragen',
            'form' => [
                'item_ids' => $done->pluck('id')->all(),
                'amount' => $sum > 0 ? Money::input($sum) : '',
                'title' => $store ? 'Einkauf '.$store->name : 'Einkauf',
                'store_id' => $store ? (string) $store->id : '',
                'category' => $store?->isDrugstore() ? 'Drogerie' : 'Lebensmittel',
                'booked_at' => today()->toDateString(),
            ],
        ];
    }
}
