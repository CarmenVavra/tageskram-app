<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Support\Hue;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Berechnungen für die Einnahmen-/Ausgabenrechnung.
 */
class FinanceService
{
    /**
     * Wandelt „YYYY-MM“ in den Monatsersten um; ungültige Werte ergeben den aktuellen Monat.
     */
    public function resolveMonth(?string $value): CarbonImmutable
    {
        if (is_string($value) && preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $value, $m)) {
            return CarbonImmutable::create((int) $m[1], (int) $m[2], 1)->startOfDay();
        }

        return CarbonImmutable::now()->startOfMonth();
    }

    /**
     * Summen eines Monats in Cent.
     *
     * @return array{income: int, expense: int, balance: int}
     */
    public function totals(CarbonInterface $month): array
    {
        $sums = Transaction::query()
            ->inMonth($month)
            ->selectRaw('type, SUM(amount_cents) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $income = (int) ($sums[TransactionType::Income->value] ?? 0);
        $expense = (int) ($sums[TransactionType::Expense->value] ?? 0);

        return ['income' => $income, 'expense' => $expense, 'balance' => $income - $expense];
    }

    /**
     * Buchungen eines Monats (optional nach Typ gefiltert), mit Geschäft eager-geladen.
     *
     * @return Collection<int, Transaction>
     */
    public function transactions(CarbonInterface $month, ?TransactionType $type = null): Collection
    {
        return Transaction::query()
            ->with('store')
            ->inMonth($month)
            ->when($type !== null, fn ($q) => $q->where('type', $type->value))
            ->orderByDesc('booked_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Buchungen nach Tag gruppiert (neueste zuerst).
     *
     * @param  Collection<int, Transaction>  $transactions
     * @return Collection<string, Collection<int, Transaction>>
     */
    public function groupByDay(Collection $transactions): Collection
    {
        return $transactions->groupBy(fn (Transaction $t): string => $t->booked_at->toDateString());
    }

    /**
     * Ausgaben-Aufschlüsselung nach Kategorie oder Geschäft.
     *
     * @param  Collection<int, Transaction>  $transactions  Buchungen des Monats (beliebiger Typ)
     * @return list<array{label: string, hue: int, cents: int, share: int, width: float}>
     */
    public function breakdown(Collection $transactions, string $by): array
    {
        $expenses = $transactions->filter(fn (Transaction $t): bool => ! $t->isIncome());
        $total = (int) $expenses->sum('amount_cents');

        if ($total === 0) {
            return [];
        }

        $groups = $expenses->groupBy(fn (Transaction $t): string => $by === 'store'
            ? ($t->store?->name ?? 'Ohne Geschäft')
            : ($t->category ?: 'Sonstiges'));

        $rows = $groups->map(function (Collection $items, string $label) use ($by): array {
            /** @var Transaction $first */
            $first = $items->first();
            $hue = $by === 'store' ? ($first->store?->hue ?? 200) : Hue::forCategory($label);

            return ['label' => $label, 'hue' => $hue, 'cents' => (int) $items->sum('amount_cents')];
        })->sortByDesc('cents')->values();

        $max = (int) $rows->max('cents');

        return $rows->map(fn (array $row): array => $row + [
            'share' => (int) round($row['cents'] / $total * 100),
            'width' => max(3, round($row['cents'] / $max * 100, 1)),
        ])->all();
    }
}
