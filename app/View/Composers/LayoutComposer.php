<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Models\ShoppingItem;
use App\Models\Store;
use App\Models\Todo;
use Illuminate\Support\Arr;
use Illuminate\View\View;

/**
 * Stellt dem Layout Navigations-Badges, Geschäfte und Kategorien bereit
 * (für Sidebar, Tab-Bar und die globalen Modals).
 */
class LayoutComposer
{
    /** @var array<string, mixed>|null */
    private ?array $cache = null;

    public function compose(View $view): void
    {
        $view->with($this->data());
    }

    /**
     * @return array<string, mixed>
     */
    private function data(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $now = now();
        $todoBadge = Todo::open()
            ->where(fn ($q) => $q->whereNotNull('due_at')->orWhereNotNull('starts_at'))
            ->get()
            ->filter(fn (Todo $t): bool => in_array($t->groupAt($now), [Todo::GROUP_OVERDUE, Todo::GROUP_TODAY], true))
            ->count();

        $layoutStores = Store::ordered()
            ->withCount(['shoppingItems as open_items_count' => fn ($q) => $q->open()->unbooked()])
            ->withCount(['shoppingItems as items_count', 'transactions as transactions_count'])
            ->get();

        $storeQuery = request()->query('store');

        return $this->cache = [
            'appConfig' => [
                'toast' => session('toast'),
                'reopen' => $this->reopenData(),
                'categories' => config('tageskram.categories'),
                // Neue Artikel bekommen das Geschäft des aktiven Filters
                'fallbackStore' => request()->routeIs('shopping.index') && is_string($storeQuery) && ctype_digit($storeQuery) ? $storeQuery : '',
            ],
            'navTodoBadge' => $todoBadge,
            'navShoppingBadge' => ShoppingItem::open()->unbooked()->count(),
            'layoutStores' => $layoutStores,
            'storeHues' => config('tageskram.store_hues'),
            'categories' => config('tageskram.categories'),
            'categoryHues' => config('tageskram.category_hues'),
        ];
    }

    /**
     * Nach einem Validierungsfehler wird das Modal mit den alten Eingaben erneut geöffnet;
     * nach dem Speichern eines Geschäfts aus der Verwaltung wird diese wieder angezeigt.
     *
     * @return array<string, mixed>|null
     */
    private function reopenData(): ?array
    {
        $old = session()->getOldInput();

        if (is_array($old) && isset($old['_modal']) && is_string($old['_modal'])) {
            $data = Arr::except($old, ['_token', '_method', '_modal', '_back']);
            $data['modal'] = $old['_modal'];
            $data['back'] = ($old['_back'] ?? '') === 'stores' ? 'stores' : null;

            return $data;
        }

        if (session('open_modal') === 'stores') {
            return ['modal' => 'stores'];
        }

        return null;
    }
}
