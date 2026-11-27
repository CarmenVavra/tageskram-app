<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\BookShoppingItemsAction;
use App\Http\Requests\BookShoppingItemsRequest;
use App\Http\Requests\StoreShoppingItemRequest;
use App\Http\Requests\UpdateShoppingItemRequest;
use App\Models\ShoppingItem;
use App\Services\ShoppingListService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShoppingItemController extends Controller
{
    public function index(Request $request, ShoppingListService $service): View
    {
        $filter = $service->resolveFilter($request->query('store'));
        $focus = $request->boolean('focus');
        $list = $service->build($filter);

        return view('shopping.index', compact('filter', 'focus', 'list'));
    }

    public function store(StoreShoppingItemRequest $request): RedirectResponse
    {
        ShoppingItem::create($request->itemAttributes());

        return back()->with('toast', ['message' => 'Artikel hinzugefügt']);
    }

    public function update(UpdateShoppingItemRequest $request, ShoppingItem $item): RedirectResponse
    {
        $item->update($request->itemAttributes());

        return back()->with('toast', ['message' => 'Artikel gespeichert']);
    }

    public function toggle(ShoppingItem $item): RedirectResponse
    {
        $item->toggle();

        return back();
    }

    public function destroy(ShoppingItem $item): RedirectResponse
    {
        $item->delete();

        return back()->with('toast', ['message' => 'Gelöscht']);
    }

    /**
     * Budget-Brücke: erledigte Artikel als Ausgabe verbuchen.
     */
    public function book(BookShoppingItemsRequest $request, BookShoppingItemsAction $action): RedirectResponse
    {
        $transaction = $action->execute($request->itemIds(), $request->bookingData());

        return back()->with('toast', [
            'message' => Money::format($transaction->amount_cents).' als Ausgabe verbucht',
            'action_label' => 'Ansehen',
            'action_url' => route('finances.index', ['month' => $transaction->booked_at->format('Y-m')]),
        ]);
    }
}
