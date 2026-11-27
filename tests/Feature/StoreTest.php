<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ShoppingItem;
use App\Models\Store;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_stores_with_open_counts(): void
    {
        $billa = Store::factory()->create(['name' => 'Billa']);
        ShoppingItem::factory()->forStore($billa)->count(2)->create();
        Store::factory()->create(['name' => 'Spar']);

        $this->get(route('stores.index'))
            ->assertOk()
            ->assertSee('Billa')
            ->assertSee('2 offen')
            ->assertSee('Nichts offen');
    }

    public function test_store_can_be_created_with_color(): void
    {
        $this->post(route('stores.store'), ['name' => ' Billa ', 'color' => '75'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('toast.message', 'Geschäft hinzugefügt');

        $store = Store::sole();
        $this->assertSame('Billa', $store->name);
        $this->assertSame(75, $store->hue);
    }

    public function test_store_name_is_required_and_unique(): void
    {
        Store::factory()->create(['name' => 'Billa']);

        $this->post(route('stores.store'), ['name' => ''])
            ->assertSessionHasErrors(['name' => 'Bitte einen Namen eingeben.']);

        $this->post(route('stores.store'), ['name' => 'Billa'])
            ->assertSessionHasErrors(['name' => 'Ein Geschäft mit diesem Namen gibt es bereits.']);

        $this->post(route('stores.store'), ['name' => 'Spar', 'color' => '999'])
            ->assertSessionHasErrors('color');

        $this->assertDatabaseCount('stores', 1);
    }

    public function test_store_can_be_updated_keeping_its_own_name(): void
    {
        $store = Store::factory()->create(['name' => 'Billa', 'color' => '75']);

        $this->put(route('stores.update', $store), ['name' => 'Billa', 'color' => '165'])
            ->assertSessionHasNoErrors();

        $this->assertSame(165, $store->refresh()->hue);
    }

    public function test_saving_from_store_manager_reopens_manager(): void
    {
        $this->from(route('shopping.index'))
            ->post(route('stores.store'), ['name' => 'Spar', '_back' => 'stores'])
            ->assertSessionHas('open_modal', 'stores');
    }

    public function test_deleting_store_keeps_items_and_transactions(): void
    {
        $store = Store::factory()->create();
        $item = ShoppingItem::factory()->forStore($store)->create();
        $transaction = Transaction::factory()->create(['store_id' => $store->id]);

        $this->delete(route('stores.destroy', $store))
            ->assertRedirect()
            ->assertSessionHas('toast.message', 'Gelöscht');

        $this->assertModelMissing($store);
        $this->assertModelExists($item);
        $this->assertModelExists($transaction);
        $this->assertNull($item->refresh()->store_id);
        $this->assertNull($transaction->refresh()->store_id);
    }

    public function test_database_constraint_nulls_store_on_delete(): void
    {
        $store = Store::factory()->create();
        $item = ShoppingItem::factory()->forStore($store)->create();

        // Direktes Löschen ohne Controller – greift der FK-Constraint nullOnDelete
        Store::whereKey($store->id)->delete();

        $this->assertNull($item->refresh()->store_id);
    }

    public function test_deleting_filtered_store_resets_filter(): void
    {
        $store = Store::factory()->create();

        $this->from(route('shopping.index', ['store' => $store->id, 'focus' => 1]))
            ->delete(route('stores.destroy', $store))
            ->assertRedirect(route('shopping.index', ['focus' => 1]));
    }
}
