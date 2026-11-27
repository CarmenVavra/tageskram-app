<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\ShoppingItem;
use App\Models\Store;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BudgetBridgeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));
    }

    public function test_booking_bar_is_prefilled_with_item_prices(): void
    {
        $billa = Store::factory()->create(['name' => 'Billa']);
        ShoppingItem::factory()->forStore($billa)->completed()->priced(239)->create(['title' => 'Butter']);
        ShoppingItem::factory()->forStore($billa)->completed()->priced(179)->create(['title' => 'Bananen']);

        $this->get(route('shopping.index', ['store' => $billa->id]))
            ->assertOk()
            ->assertSee('2 Artikel erledigt')
            ->assertSee('Beträge zusammen: € 4,18')
            ->assertSee('Als Ausgabe verbuchen')
            ->assertSee('Einkauf Billa');
    }

    public function test_completed_items_can_be_booked_as_expense(): void
    {
        $billa = Store::factory()->create(['name' => 'Billa']);
        $butter = ShoppingItem::factory()->forStore($billa)->completed()->priced(239)->create();
        $bananen = ShoppingItem::factory()->forStore($billa)->completed()->priced(179)->create();
        $open = ShoppingItem::factory()->forStore($billa)->create();

        $this->from(route('shopping.index', ['store' => $billa->id]))
            ->post(route('shopping.book'), [
                'item_ids' => [$butter->id, $bananen->id],
                'amount' => '4,18',
                'title' => 'Einkauf Billa',
                'store_id' => (string) $billa->id,
                'category' => 'Lebensmittel',
                'booked_at' => '2026-11-26',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('shopping.index', ['store' => $billa->id]))
            ->assertSessionHas('toast.message', '€ 4,18 als Ausgabe verbucht')
            ->assertSessionHas('toast.action_url', route('finances.index', ['month' => '2026-11']));

        $tx = Transaction::sole();
        $this->assertSame(TransactionType::Expense, $tx->type);
        $this->assertSame(418, $tx->amount_cents);
        $this->assertSame($billa->id, $tx->store_id);
        $this->assertSame('2026-11-26', $tx->booked_at->toDateString());
        $this->assertNull($tx->shopping_item_id);

        $this->assertNotNull($butter->refresh()->booked_at);
        $this->assertNotNull($bananen->refresh()->booked_at);
        $this->assertNull($open->refresh()->booked_at);

        // verbuchte Artikel verschwinden aus der Liste, die Ausgabe zählt im Monatssaldo
        $this->get(route('finances.index'))->assertSee('Einkauf Billa')->assertSee('− € 4,18');
    }

    public function test_single_item_booking_links_shopping_item(): void
    {
        $item = ShoppingItem::factory()->completed()->create();

        $this->post(route('shopping.book'), [
            'item_ids' => [$item->id],
            'amount' => '9,90',
        ])->assertSessionHasNoErrors();

        $tx = Transaction::sole();
        $this->assertSame($item->id, $tx->shopping_item_id);
        $this->assertSame('Einkauf', $tx->title);
        $this->assertSame('Lebensmittel', $tx->category);
        $this->assertSame('2026-11-26', $tx->booked_at->toDateString());
    }

    public function test_already_booked_items_are_not_booked_twice(): void
    {
        $item = ShoppingItem::factory()->completed()->create(['booked_at' => now()->subDay()]);

        $this->post(route('shopping.book'), ['item_ids' => [$item->id], 'amount' => '5']);

        $this->assertNull(Transaction::sole()->shopping_item_id);
        $this->assertSame(now()->subDay()->toDateString(), $item->refresh()->booked_at->toDateString());
    }

    public function test_booking_requires_amount_and_items(): void
    {
        $this->post(route('shopping.book'), ['item_ids' => [], 'amount' => ''])
            ->assertSessionHasErrors([
                'item_ids',
                'amount' => 'Bitte den Kassenbetrag eingeben.',
            ]);

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_deleting_linked_item_keeps_transaction(): void
    {
        $item = ShoppingItem::factory()->completed()->create();
        $this->post(route('shopping.book'), ['item_ids' => [$item->id], 'amount' => '3']);

        $this->delete(route('shopping.destroy', $item));

        $this->assertNull(Transaction::sole()->shopping_item_id);
    }
}
