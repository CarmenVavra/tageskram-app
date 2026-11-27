<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-26 14:00:00'));
    }

    public function test_index_groups_open_todos_and_lists_completed(): void
    {
        Todo::factory()->overdue()->create(['title' => 'Zahnarzt']);
        Todo::factory()->dueToday()->create(['title' => 'Strom melden']);
        Todo::factory()->upcoming()->create(['title' => 'Geschenk kaufen']);
        Todo::factory()->create(['title' => 'Pflanzen umtopfen']);
        Todo::factory()->completed()->create(['title' => 'Miete überweisen']);

        $this->get(route('todos.index'))
            ->assertOk()
            ->assertSeeInOrder(['Überfällig', 'Zahnarzt', 'Heute', 'Strom melden', 'Geplant', 'Geschenk kaufen', 'Ohne Datum', 'Pflanzen umtopfen', 'Erledigt', 'Miete überweisen'])
            ->assertSee('4 offen · 1 erledigt');
    }

    public function test_index_shows_empty_state(): void
    {
        $this->get(route('todos.index'))
            ->assertOk()
            ->assertSee('Noch keine Todos. Lege dein erstes an.');
    }

    public function test_todo_can_be_created_with_title_only(): void
    {
        $this->from(route('todos.index'))
            ->post(route('todos.store'), ['title' => '  Mama anrufen  '])
            ->assertRedirect(route('todos.index'))
            ->assertSessionHas('toast.message', 'Todo hinzugefügt');

        $todo = Todo::sole();
        $this->assertSame('Mama anrufen', $todo->title);
        $this->assertNull($todo->starts_at);
        $this->assertNull($todo->due_at);
        $this->assertNull($todo->completed_at);
        $this->assertSame(Todo::GROUP_UNSCHEDULED, $todo->group);
    }

    public function test_todo_can_be_created_with_start_and_due(): void
    {
        $this->post(route('todos.store'), [
            'title' => 'Steuerunterlagen sortieren',
            'start_date' => '2026-11-26',
            'start_time' => '19:30',
            'due_date' => '2026-11-26',
            'due_time' => '21:00',
        ])->assertSessionHasNoErrors();

        $todo = Todo::sole();
        $this->assertSame('2026-11-26 19:30', $todo->starts_at->format('Y-m-d H:i'));
        $this->assertSame('2026-11-26 21:00', $todo->due_at->format('Y-m-d H:i'));
        $this->assertTrue($todo->start_has_time);
        $this->assertTrue($todo->due_has_time);
        $this->assertSame('Heute, 19:30–21:00', $todo->when_label);
        $this->assertSame(Todo::GROUP_TODAY, $todo->group);
    }

    public function test_due_date_without_time_is_stored_as_date_only(): void
    {
        $this->post(route('todos.store'), ['title' => 'Geschenk', 'due_date' => '2026-12-05'])
            ->assertSessionHasNoErrors();

        $todo = Todo::sole();
        $this->assertFalse($todo->due_has_time);
        $this->assertSame('Bis Sa., 5. Dez.', $todo->when_label);
        $this->assertSame(Todo::GROUP_UPCOMING, $todo->group);
    }

    public function test_todo_modal_offers_due_date_presets(): void
    {
        $this->get(route('todos.index'))
            ->assertOk()
            ->assertSeeInOrder(['Heute', 'Morgen', 'Diese Woche', 'Nächste Woche', 'Dieses Monat', 'Kein Datum'])
            ->assertSee("setDue('thisWeek')", false)
            ->assertSee("setDue('nextWeek')", false)
            ->assertSee("setDue('thisMonth')", false);
    }

    public function test_todo_due_end_of_month_is_grouped_as_upcoming(): void
    {
        // „Dieses Monat“ setzt das Fälligkeitsdatum auf den Monatsletzten
        $this->post(route('todos.store'), ['title' => 'HDI schreiben', 'due_date' => '2026-11-30'])
            ->assertSessionHasNoErrors();

        $todo = Todo::sole();
        $this->assertSame(Todo::GROUP_UPCOMING, $todo->group);
        $this->assertSame('Bis Mo., 30. Nov.', $todo->when_label);
    }

    public function test_title_is_required_with_german_message(): void
    {
        $this->from(route('todos.index'))
            ->post(route('todos.store'), ['title' => '   ', '_modal' => 'todo'])
            ->assertRedirect(route('todos.index'))
            ->assertSessionHasErrors(['title' => 'Bitte eine Bezeichnung eingeben.']);

        $this->assertDatabaseCount('todos', 0);
    }

    public function test_validation_error_reopens_modal_with_old_input(): void
    {
        $this->from(route('todos.index'))
            ->post(route('todos.store'), ['title' => '', 'due_date' => '2026-11-30', '_modal' => 'todo']);

        $this->get(route('todos.index'))
            ->assertSee('Bitte eine Bezeichnung eingeben.')
            ->assertSee('\u0022modal\u0022:\u0022todo\u0022', false);
    }

    public function test_due_must_not_be_before_start(): void
    {
        $this->post(route('todos.store'), [
            'title' => 'Falsch herum',
            'start_date' => '2026-11-28',
            'due_date' => '2026-11-27',
        ])->assertSessionHasErrors(['due_date' => '„Bis wann“ darf nicht vor „Wann“ liegen.']);

        $this->assertDatabaseCount('todos', 0);
    }

    public function test_same_day_due_time_before_start_time_is_rejected(): void
    {
        $this->post(route('todos.store'), [
            'title' => 'Termin',
            'start_date' => '2026-11-28',
            'start_time' => '10:00',
            'due_date' => '2026-11-28',
            'due_time' => '09:00',
        ])->assertSessionHasErrors('due_date');
    }

    public function test_invalid_dates_are_rejected(): void
    {
        $this->post(route('todos.store'), [
            'title' => 'Termin',
            'start_date' => '31.12.2026',
            'due_time' => '25:99',
        ])->assertSessionHasErrors(['start_date', 'due_time']);
    }

    public function test_todo_can_be_updated_and_marked_completed(): void
    {
        $todo = Todo::factory()->create(['title' => 'Alt']);

        $this->put(route('todos.update', $todo), [
            'title' => 'Neu',
            'due_date' => '2026-11-27',
            'completed' => '1',
        ])->assertSessionHasNoErrors()->assertSessionHas('toast.message', 'Todo gespeichert');

        $todo->refresh();
        $this->assertSame('Neu', $todo->title);
        $this->assertSame('2026-11-27', $todo->due_at->toDateString());
        $this->assertNotNull($todo->completed_at);

        $this->put(route('todos.update', $todo), ['title' => 'Neu', 'completed' => '0']);
        $this->assertNull($todo->refresh()->completed_at);
        $this->assertNull($todo->due_at);
    }

    public function test_toggle_switches_between_open_and_completed(): void
    {
        $todo = Todo::factory()->create();

        $this->patch(route('todos.toggle', $todo))->assertRedirect();
        $this->assertNotNull($todo->refresh()->completed_at);

        $this->patch(route('todos.toggle', $todo))->assertRedirect();
        $this->assertNull($todo->refresh()->completed_at);
    }

    public function test_todo_can_be_deleted(): void
    {
        $todo = Todo::factory()->create();

        $this->delete(route('todos.destroy', $todo))
            ->assertRedirect()
            ->assertSessionHas('toast.message', 'Gelöscht');

        $this->assertModelMissing($todo);
    }

    public function test_forms_contain_csrf_token(): void
    {
        // Sicherstellen, dass alle Formulare das @csrf-Feld enthalten
        $this->get(route('todos.index'))->assertSee('name="_token"', false);
    }
}
