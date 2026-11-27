<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ShoppingItem;
use App\Models\Store;
use App\Models\Todo;
use App\Services\FinanceService;
use App\Support\GermanDate;
use Carbon\CarbonInterface;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(FinanceService $finance): View
    {
        $now = now();
        $groups = Todo::groupOpen(Todo::open()->get());
        $dueTodos = collect($groups->get(Todo::GROUP_OVERDUE, []))
            ->concat($groups->get(Todo::GROUP_TODAY, []))
            ->values();

        // Ab morgen geplante Todos bis Sonntag bzw. bis Monatsende
        $upcoming = collect($groups->get(Todo::GROUP_UPCOMING, []));
        $weekTodos = Todo::plannedUntil($upcoming, $now->copy()->endOfWeek(CarbonInterface::SUNDAY));
        $monthTodos = Todo::plannedUntil($upcoming, $now->copy()->endOfMonth());

        $openItems = ShoppingItem::query()->with('store')->open()->unbooked()->orderBy('id')->get();
        $stores = Store::ordered()->get();
        $shoppingRows = $stores
            ->map(fn (Store $store): array => ['store' => $store, 'items' => $openItems->where('store_id', $store->id)->values()])
            ->push(['store' => null, 'items' => $openItems->whereNull('store_id')->values()])
            ->filter(fn (array $row): bool => $row['items']->isNotEmpty())
            ->values();

        $totals = $finance->totals($now);
        $sum = max(1, $totals['income'] + $totals['expense']);
        $incomeShare = round($totals['income'] / $sum * 100, 2);

        $dateLabel = GermanDate::long($now);
        $greeting = GermanDate::greeting($now);
        $monthName = GermanDate::monthName($now);
        $openItemCount = $openItems->count();

        return view('dashboard', compact(
            'dueTodos', 'weekTodos', 'monthTodos', 'shoppingRows', 'totals', 'incomeShare', 'dateLabel', 'greeting', 'monthName', 'openItemCount',
        ));
    }
}
