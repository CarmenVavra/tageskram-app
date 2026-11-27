<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ShoppingItem;
use App\Models\Store;
use App\Models\Todo;
use App\Models\Transaction;
use App\Models\User;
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

    public function test_dashboard_shows_todos_for_this_week_and_this_month(): void
    {
        // „Heute“ ist Do., 26.11.2026 – Woche endet So., 29.11., Monat am Mo., 30.11.
        Todo::factory()->dueToday()->create(['title' => 'Heute erledigen']);
        Todo::factory()->create(['title' => 'Bis Samstag', 'due_at' => '2026-11-28']);
        Todo::factory()->create(['title' => 'Start Sonntag', 'starts_at' => '2026-11-29 10:00', 'start_has_time' => true]);
        Todo::factory()->create(['title' => 'Monatsende', 'due_at' => '2026-11-30']);
        Todo::factory()->create(['title' => 'Dezember-Termin', 'due_at' => '2026-12-02']);
        Todo::factory()->completed()->create(['title' => 'Schon erledigt', 'due_at' => '2026-11-28']);

        $response = $this->get(route('dashboard'))->assertOk();

        $response->assertSeeInOrder(['Heute', 'Diese Woche', 'Dieses Monat']);
        $response->assertSeeInOrder(['id="due-panel-week"', 'Bis Samstag', 'Start Sonntag', 'id="due-panel-month"'], false);
        $response->assertSeeInOrder(['id="due-panel-month"', 'Bis Samstag', 'Start Sonntag', 'Monatsende'], false);
        $response->assertDontSee('Dezember-Termin');
        $response->assertDontSee('Schon erledigt');

        $view = $response->viewData('weekTodos')->pluck('title')->all();
        $this->assertSame(['Bis Samstag', 'Start Sonntag'], $view);
        $this->assertSame(['Bis Samstag', 'Start Sonntag', 'Monatsende'], $response->viewData('monthTodos')->pluck('title')->all());
        $this->assertSame(['Heute erledigen'], $response->viewData('dueTodos')->pluck('title')->all());
    }

    public function test_dashboard_empty_states(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Für heute ist nichts mehr offen. Gönn dir eine Pause.')
            ->assertSee('Für den Rest der Woche ist nichts geplant.')
            ->assertSee('Für den Rest des Monats ist nichts geplant.')
            ->assertSee('Die Einkaufsliste ist leer.');
    }

    public function test_all_pages_render_with_seed_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::firstWhere('email', 'demo@tageskram.test'));

        foreach (['dashboard', 'todos.index', 'shopping.index', 'stores.index', 'finances.index'] as $route) {
            $this->get(route($route))->assertOk();
        }

        $this->get(route('shopping.index', ['store' => Store::first()->id, 'focus' => 1]))->assertOk();
    }
}
