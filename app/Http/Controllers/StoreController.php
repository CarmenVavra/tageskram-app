<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreStoreRequest;
use App\Http\Requests\UpdateStoreRequest;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        $stores = Store::ordered()
            ->withCount(['shoppingItems as open_items_count' => fn ($q) => $q->open()->unbooked()])
            ->get();

        return view('stores.index', compact('stores'));
    }

    public function store(StoreStoreRequest $request): RedirectResponse
    {
        $attributes = $request->storeAttributes();
        $attributes['sort_order'] = (int) Store::max('sort_order') + 1;

        Store::create($attributes);

        return back()
            ->with('toast', ['message' => 'Geschäft hinzugefügt'])
            ->with('open_modal', $request->input('_back') === 'stores' ? 'stores' : null);
    }

    public function update(UpdateStoreRequest $request, Store $store): RedirectResponse
    {
        $store->update($request->storeAttributes());

        return back()
            ->with('toast', ['message' => 'Geschäft gespeichert'])
            ->with('open_modal', $request->input('_back') === 'stores' ? 'stores' : null);
    }

    public function destroy(Request $request, Store $store): RedirectResponse
    {
        // Artikel und Buchungen bleiben erhalten – die Zuordnung wird geleert
        // (DB-Constraint nullOnDelete; explizit für Datenbanken ohne FK-Unterstützung).
        DB::transaction(function () use ($store): void {
            $store->shoppingItems()->update(['store_id' => null]);
            $store->transactions()->update(['store_id' => null]);
            $store->delete();
        });

        return redirect()->to($this->backWithoutStoreFilter($store))
            ->with('toast', ['message' => 'Gelöscht'])
            ->with('open_modal', $request->input('_back') === 'stores' ? 'stores' : null);
    }

    /**
     * Stand ein Filter auf dem gelöschten Geschäft, wird er auf „Alle“ zurückgesetzt.
     */
    private function backWithoutStoreFilter(Store $store): string
    {
        $previous = url()->previous();
        $parts = parse_url($previous);
        parse_str($parts['query'] ?? '', $query);

        if (($query['store'] ?? null) === (string) $store->id) {
            unset($query['store']);
            $base = strtok($previous, '?');

            return $query === [] ? $base : $base.'?'.http_build_query($query);
        }

        return $previous;
    }
}
