<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ShoppingItem;
use App\Models\Store;
use App\Models\Todo;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Jedes Konto sieht und ändert ausschließlich seine eigenen Daten.
 */
class DataIsolationTest extends TestCase
{
    use RefreshDatabase;

    private User $other;

    private Todo $otherTodo;

    private Store $otherStore;

    private ShoppingItem $otherItem;

    private Transaction $otherTransaction;

    protected function setUp(): void
    {
        parent::setUp();

        // Daten eines fremden Kontos anlegen
        $this->other = User::factory()->create();
        $this->actingAs($this->other);
        $this->otherTodo = Todo::factory()->dueToday()->create(['title' => 'Fremdes Todo']);
        $this->otherStore = Store::factory()->create(['name' => 'Billa']);
        $this->otherItem = ShoppingItem::factory()->forStore($this->otherStore)->create(['title' => 'Fremde Milch']);
        $this->otherTransaction = Transaction::factory()->expense()->create(['title' => 'Fremde Miete']);

        $this->actingAs($this->user);
    }

    public function test_new_records_belong_to_the_logged_in_user(): void
    {
        $this->post(route('todos.store'), ['title' => 'Mein Todo'])->assertSessionHasNoErrors();

        $this->assertSame($this->user->id, Todo::sole()->user_id);
        $this->assertSame($this->other->id, $this->otherTodo->user_id);
    }

    public function test_foreign_data_is_not_listed(): void
    {
        $this->get(route('dashboard'))->assertOk()->assertDontSee('Fremdes Todo')->assertDontSee('Fremde Milch');
        $this->get(route('todos.index'))->assertOk()->assertDontSee('Fremdes Todo');
        $this->get(route('shopping.index'))->assertOk()->assertDontSee('Fremde Milch')->assertDontSee('Billa');
        $this->get(route('finances.index'))->assertOk()->assertDontSee('Fremde Miete');
    }

    public function test_foreign_records_cannot_be_changed_or_deleted(): void
    {
        $this->patch(route('todos.toggle', $this->otherTodo))->assertNotFound();
        $this->put(route('todos.update', $this->otherTodo), ['title' => 'Gekapert'])->assertNotFound();
        $this->delete(route('todos.destroy', $this->otherTodo))->assertNotFound();
        $this->delete(route('stores.destroy', $this->otherStore))->assertNotFound();
        $this->patch(route('shopping.toggle', $this->otherItem))->assertNotFound();
        $this->delete(route('finances.destroy', $this->otherTransaction))->assertNotFound();

        $this->assertSame('Fremdes Todo', $this->otherTodo->refresh()->title);
        $this->assertModelExists($this->otherStore);
        $this->assertNull($this->otherItem->refresh()->completed_at);
        $this->assertModelExists($this->otherTransaction);
    }

    public function test_foreign_store_and_items_cannot_be_referenced(): void
    {
        $this->post(route('shopping.store'), ['title' => 'Brot', 'store_id' => $this->otherStore->id])
            ->assertSessionHasErrors('store_id');

        $this->post(route('shopping.book'), ['item_ids' => [$this->otherItem->id], 'amount' => '5,00'])
            ->assertSessionHasErrors('item_ids.0');

        $this->assertNull($this->otherItem->refresh()->booked_at);
    }

    public function test_store_names_are_unique_per_user_only(): void
    {
        $this->post(route('stores.store'), ['name' => 'Billa'])->assertSessionHasNoErrors();
        $this->post(route('stores.store'), ['name' => 'Billa'])->assertSessionHasErrors('name');

        $this->assertSame(2, Store::withoutGlobalScopes()->where('name', 'Billa')->count());
    }
}
