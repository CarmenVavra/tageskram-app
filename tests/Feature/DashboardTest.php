<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ShoppingItem;
use App\Models\Store;
use App\Models\Todo;
use App\Models\Transaction;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-26 19:00:00'));
    }

    public function test_dashboard_shows_due_todos_shopping_and_balance(): void
    {
        Todo::factory()->overdue()->create(['title' => 'Zahnarzt']);
        Todo::factory()->dueToday()->create(['title' => 'Strom melden']);
        Todo::factory()->upcoming()->create(['title' => 'Geschenk kaufen']);
        $billa = Store::factory()->create(['name' => 'Billa']);
        ShoppingItem::factory()->forStore($billa)->create(['title' => 'Milch 1,5 %']);
        Transaction::factory()->income()->create(['amount_cents' => 264500]);
        Transaction::factory()->expense()->create(['amount_cents' => 116228]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Donnerstag, 26. November')
            ->assertSee('Guten Abend')
            ->assertSee('2 Todos heute fällig · 1 Artikel auf der Einkaufsliste')
            ->assertSeeInOrder(['Heute fällig', 'Zahnarzt', 'Strom melden'])
            ->assertDontSee('Geschenk kaufen')
            ->assertSee('Milch 1,5 %')
            ->assertSee('Saldo November')
            ->assertSee('€ 1.482,72');
    }

    public function test_dashboard_empty_states(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Für heute ist nichts mehr offen. Gönn dir eine Pause.')
            ->assertSee('Die Einkaufsliste ist leer.');
    }

    public function test_all_pages_render_with_seed_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['dashboard', 'todos.index', 'shopping.index', 'stores.index', 'finances.index'] as $route) {
            $this->get(route($route))->assertOk();
        }

        $this->get(route('shopping.index', ['store' => Store::first()->id, 'focus' => 1]))->assertOk();
    }
}
