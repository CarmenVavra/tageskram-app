<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ShoppingItem;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShoppingItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_groups_open_items_by_store(): void
    {
        $billa = Store::factory()->create(['name' => 'Billa', 'sort_order' => 0]);
        $hofer = Store::factory()->create(['name' => 'Hofer', 'sort_order' => 1]);
        ShoppingItem::factory()->forStore($hofer)->create(['title' => 'Kaffee']);
        ShoppingItem::factory()->forStore($billa)->create(['title' => 'Milch']);
        ShoppingItem::factory()->create(['title' => 'Batterien']);
        ShoppingItem::factory()->forStore($billa)->completed()->create(['title' => 'Butter']);

        $this->get(route('shopping.index'))
            ->assertOk()
            ->assertSee('3 offen · 1 erledigt')
            ->assertSeeInOrder(['Billa', 'Milch', 'Hofer', 'Kaffee', 'Ohne Geschäft', 'Batterien', 'Erledigt', 'Butter']);
    }

    public function test_index_filters_by_store(): void
    {
        $billa = Store::factory()->create(['name' => 'Billa']);
        $hofer = Store::factory()->create(['name' => 'Hofer']);
        ShoppingItem::factory()->forStore($billa)->create(['title' => 'Milch']);
        ShoppingItem::factory()->forStore($hofer)->create(['title' => 'Kaffee']);
        ShoppingItem::factory()->create(['title' => 'Batterien']);

        $this->get(route('shopping.index', ['store' => $billa->id]))
            ->assertOk()
            ->assertSee('Milch')
            ->assertDontSee('Kaffee')
            ->assertDontSee('Batterien');
    }

    public function test_index_filters_items_without_store(): void
    {
        $billa = Store::factory()->create(['name' => 'Billa']);
        ShoppingItem::factory()->forStore($billa)->create(['title' => 'Milch']);
        ShoppingItem::factory()->create(['title' => 'Batterien']);

        $this->get(route('shopping.index', ['store' => 'none']))
            ->assertOk()
            ->assertSee('Batterien')
            ->assertDontSee('Milch');
    }

    public function test_unknown_filter_falls_back_to_all(): void
    {
        ShoppingItem::factory()->create(['title' => 'Batterien']);

        $this->get(route('shopping.index', ['store' => '999']))
            ->assertOk()
            ->assertSee('Batterien');
    }

    public function test_focus_mode_shows_progress_and_hides_quick_add(): void
    {
        $billa = Store::factory()->create(['name' => 'Billa']);
        ShoppingItem::factory()->forStore($billa)->create(['title' => 'Milch']);
        ShoppingItem::factory()->forStore($billa)->completed()->create(['title' => 'Butter']);

        $this->get(route('shopping.index', ['store' => $billa->id, 'focus' => 1]))
            ->assertOk()
            ->assertSee('Im Geschäft')
            ->assertSee('1 von 2 erledigt')
            ->assertDontSee('Artikel eintippen, Enter drücken');
    }

    public function test_item_can_be_created_with_title_only(): void
    {
        $this->post(route('shopping.store'), ['title' => 'Topfen'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('toast.message', 'Artikel hinzugefügt');

        $item = ShoppingItem::sole();
        $this->assertSame('Topfen', $item->title);
        $this->assertNull($item->store_id);
        $this->assertNull($item->quantity);
        $this->assertNull($item->price_cents);
    }

    public function test_item_can_be_created_with_store_quantity_and_price(): void
    {
        $store = Store::factory()->create();

        $this->post(route('shopping.store'), [
            'title' => 'Butter',
            'store_id' => (string) $store->id,
            'quantity' => '250 g',
            'price' => '2,39',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('shopping_items', [
            'title' => 'Butter',
            'store_id' => $store->id,
            'quantity' => '250 g',
            'price_cents' => 239,
        ]);
    }

    public function test_item_validation(): void
    {
        $this->post(route('shopping.store'), ['title' => '', 'store_id' => '999', 'price' => 'abc'])
            ->assertSessionHasErrors([
                'title' => 'Bitte eine Bezeichnung eingeben.',
                'store_id' => 'Dieses Geschäft gibt es nicht mehr.',
                'price',
            ]);

        $this->assertDatabaseCount('shopping_items', 0);
    }

    public function test_item_can_be_updated(): void
    {
        $item = ShoppingItem::factory()->create(['title' => 'Milch']);
        $store = Store::factory()->create();

        $this->put(route('shopping.update', $item), [
            'title' => 'Milch 1,5 %',
            'store_id' => (string) $store->id,
            'quantity' => '2x',
            'price' => '',
            'completed' => '1',
        ])->assertSessionHasNoErrors()->assertSessionHas('toast.message', 'Artikel gespeichert');

        $item->refresh();
        $this->assertSame('Milch 1,5 %', $item->title);
        $this->assertSame($store->id, $item->store_id);
        $this->assertSame('2x', $item->quantity);
        $this->assertNotNull($item->completed_at);
    }

    public function test_toggle_switches_status(): void
    {
        $item = ShoppingItem::factory()->create();

        $this->patch(route('shopping.toggle', $item))->assertRedirect();
        $this->assertNotNull($item->refresh()->completed_at);

        $this->patch(route('shopping.toggle', $item))->assertRedirect();
        $this->assertNull($item->refresh()->completed_at);
    }

    public function test_item_can_be_deleted(): void
    {
        $item = ShoppingItem::factory()->create();

        $this->delete(route('shopping.destroy', $item))
            ->assertRedirect()
            ->assertSessionHas('toast.message', 'Gelöscht');

        $this->assertModelMissing($item);
    }

    public function test_booked_items_are_hidden_from_the_list(): void
    {
        ShoppingItem::factory()->completed()->create(['title' => 'Schon verbucht', 'booked_at' => now()]);

        $this->get(route('shopping.index'))
            ->assertOk()
            ->assertDontSee('Schon verbucht');
    }
}
