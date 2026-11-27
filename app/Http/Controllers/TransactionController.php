<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request, FinanceService $finance): View
    {
        $month = $finance->resolveMonth($request->query('month'));
        $typeFilter = in_array($request->query('type'), ['income', 'expense'], true) ? $request->query('type') : 'all';

        $monthTransactions = $finance->transactions($month);
        $totals = $finance->totals($month);
        $byCategory = $finance->breakdown($monthTransactions, 'category');
        $byStore = $finance->breakdown($monthTransactions, 'store');
        $listed = $typeFilter === 'all'
            ? $monthTransactions
            : $monthTransactions->filter(fn (Transaction $t): bool => $t->type === TransactionType::from($typeFilter))->values();
        $days = $finance->groupByDay($listed);

        $prevMonth = $month->subMonthNoOverflow()->format('Y-m');
        $nextMonth = $month->addMonthNoOverflow()->format('Y-m');
        $isCurrentMonth = $month->isSameMonth(now());

        return view('finances.index', compact(
            'month', 'typeFilter', 'totals', 'byCategory', 'byStore', 'days', 'prevMonth', 'nextMonth', 'isCurrentMonth',
        ));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $transaction = Transaction::create($request->transactionAttributes());

        return $this->redirectAfterSave($transaction, 'Buchung hinzugefügt');
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $transaction->update($request->transactionAttributes());

        return $this->redirectAfterSave($transaction, 'Buchung gespeichert');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return back()->with('toast', ['message' => 'Gelöscht']);
    }

    /**
     * Auf der Finanzseite springt die Ansicht in den Monat der Buchung.
     */
    private function redirectAfterSave(Transaction $transaction, string $message): RedirectResponse
    {
        $previous = url()->previous();
        $toast = ['message' => $message];

        if (str_starts_with($previous, route('finances.index'))) {
            parse_str((string) parse_url($previous, PHP_URL_QUERY), $query);
            $query['month'] = $transaction->booked_at->format('Y-m');

            return redirect()->route('finances.index', $query)->with('toast', $toast);
        }

        return back()->with('toast', $toast);
    }
}
