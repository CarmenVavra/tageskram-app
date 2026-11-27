<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Todo;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TodoGroupingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-26 14:00:00'));
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: string, 2: string}>
     */
    public static function cases(): array
    {
        return [
            'ohne Datum' => [[], Todo::GROUP_UNSCHEDULED, ''],
            'fällig gestern' => [['due_at' => '2026-11-25'], Todo::GROUP_OVERDUE, 'Bis gestern'],
            'fällig heute, Zeit vorbei' => [['due_at' => '2026-11-26 09:00', 'due_has_time' => true], Todo::GROUP_OVERDUE, 'Bis heute, 09:00'],
            'fällig heute, später' => [['due_at' => '2026-11-26 17:30', 'due_has_time' => true], Todo::GROUP_TODAY, 'Bis heute, 17:30'],
            'fällig heute ohne Zeit' => [['due_at' => '2026-11-26'], Todo::GROUP_TODAY, 'Bis heute'],
            'gestartet, fällig später' => [['starts_at' => '2026-11-25', 'due_at' => '2026-11-30'], Todo::GROUP_TODAY, 'Gestern → Mo., 30. Nov.'],
            'nur Start heute' => [['starts_at' => '2026-11-26 19:30', 'start_has_time' => true], Todo::GROUP_TODAY, 'Ab heute, 19:30'],
            'nur Start morgen' => [['starts_at' => '2026-11-27 19:30', 'start_has_time' => true], Todo::GROUP_UPCOMING, 'Ab morgen, 19:30'],
            'geplant, gleicher Tag' => [
                ['starts_at' => '2026-11-28 08:30', 'start_has_time' => true, 'due_at' => '2026-11-28 10:00', 'due_has_time' => true],
                Todo::GROUP_UPCOMING,
                'Sa., 28. Nov., 08:30–10:00',
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    #[DataProvider('cases')]
    public function test_grouping_and_label(array $attributes, string $group, string $label): void
    {
        $todo = new Todo(array_merge(['title' => 'Test'], $attributes));

        $this->assertSame($group, $todo->group);
        $this->assertSame($label, $todo->when_label);
    }

    public function test_completed_todo_is_in_completed_group(): void
    {
        $todo = new Todo(['title' => 'x', 'due_at' => '2026-11-20', 'completed_at' => now()]);

        $this->assertSame(Todo::GROUP_COMPLETED, $todo->group);
    }

    public function test_group_open_sorts_by_date_and_time_and_drops_empty_groups(): void
    {
        $todos = collect([
            new Todo(['title' => 'C', 'due_at' => '2026-11-26']),
            new Todo(['title' => 'A', 'due_at' => '2026-11-26 15:00', 'due_has_time' => true]),
            new Todo(['title' => 'B', 'due_at' => '2026-11-26 18:30', 'due_has_time' => true]),
            new Todo(['title' => 'D']),
        ]);

        $groups = Todo::groupOpen($todos);

        $this->assertSame([Todo::GROUP_TODAY, Todo::GROUP_UNSCHEDULED], $groups->keys()->all());
        $this->assertSame(['A', 'B', 'C'], $groups[Todo::GROUP_TODAY]->pluck('title')->all());
    }
}
