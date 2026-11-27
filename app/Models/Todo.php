<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use App\Support\GermanDate;
use Carbon\CarbonInterface;
use Database\Factories\TodoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property Carbon|null $starts_at
 * @property bool $start_has_time
 * @property Carbon|null $due_at
 * @property bool $due_has_time
 * @property Carbon|null $completed_at
 * @property-read string $group
 * @property-read string $when_label
 */
class Todo extends Model
{
    use BelongsToUser;

    /** @use HasFactory<TodoFactory> */
    use HasFactory;

    public const GROUP_OVERDUE = 'overdue';

    public const GROUP_TODAY = 'today';

    public const GROUP_UPCOMING = 'upcoming';

    public const GROUP_UNSCHEDULED = 'unscheduled';

    public const GROUP_COMPLETED = 'completed';

    /** Anzeigenamen der offenen Gruppen in fester Reihenfolge. */
    public const GROUP_LABELS = [
        self::GROUP_OVERDUE => 'Überfällig',
        self::GROUP_TODAY => 'Heute',
        self::GROUP_UPCOMING => 'Geplant',
        self::GROUP_UNSCHEDULED => 'Ohne Datum',
    ];

    protected $fillable = [
        'title',
        'starts_at',
        'start_has_time',
        'due_at',
        'due_has_time',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'start_has_time' => 'boolean',
            'due_at' => 'datetime',
            'due_has_time' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /** @param Builder<Todo> $query */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('completed_at');
    }

    /** @param Builder<Todo> $query */
    public function scopeCompleted(Builder $query): void
    {
        $query->whereNotNull('completed_at');
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    public function toggle(): void
    {
        $this->completed_at = $this->isCompleted() ? null : now();
        $this->save();
    }

    /**
     * Gruppe: overdue | today | upcoming | unscheduled | completed.
     *
     * @return Attribute<string, never>
     */
    protected function group(): Attribute
    {
        return Attribute::get(fn (): string => $this->groupAt(now()));
    }

    public function groupAt(CarbonInterface $now): string
    {
        if ($this->isCompleted()) {
            return self::GROUP_COMPLETED;
        }

        $today = $now->copy()->startOfDay();
        $start = $this->starts_at?->copy()->startOfDay();

        if ($this->due_at !== null) {
            $due = $this->due_at->copy()->startOfDay();

            if ($due->lt($today) || ($due->equalTo($today) && $this->due_has_time && $this->due_at->lt($now))) {
                return self::GROUP_OVERDUE;
            }

            if ($due->equalTo($today)) {
                return self::GROUP_TODAY;
            }

            return $start !== null && $start->lte($today) ? self::GROUP_TODAY : self::GROUP_UPCOMING;
        }

        if ($start !== null) {
            return $start->lte($today) ? self::GROUP_TODAY : self::GROUP_UPCOMING;
        }

        return self::GROUP_UNSCHEDULED;
    }

    /**
     * Zeit-Chip-Text, z. B. „Heute, 19:30–21:00“, „Bis Di., 24. Nov.“, „Ab morgen, 19:30“.
     *
     * @return Attribute<string, never>
     */
    protected function whenLabel(): Attribute
    {
        return Attribute::get(function (): string {
            $start = $this->starts_at;
            $due = $this->due_at;
            $startTime = $start && $this->start_has_time ? $start->format('H:i') : null;
            $dueTime = $due && $this->due_has_time ? $due->format('H:i') : null;

            if ($start && $due) {
                if ($start->isSameDay($due)) {
                    $day = GermanDate::relative($start);

                    return match (true) {
                        $startTime !== null && $dueTime !== null => "{$day}, {$startTime}–{$dueTime}",
                        $startTime !== null => "{$day}, ab {$startTime}",
                        $dueTime !== null => "{$day}, bis {$dueTime}",
                        default => $day,
                    };
                }

                return GermanDate::relative($start).($startTime !== null ? ', '.$startTime : '')
                    .' → '.GermanDate::relative($due).($dueTime !== null ? ', '.$dueTime : '');
            }

            if ($due) {
                return 'Bis '.GermanDate::relative($due, true).($dueTime !== null ? ', '.$dueTime : '');
            }

            if ($start) {
                return 'Ab '.GermanDate::relative($start, true).($startTime !== null ? ', '.$startTime : '');
            }

            return '';
        });
    }

    /** Sortierschlüssel: Datum + Zeit; ohne Zeit ans Ende des Tages, ohne Datum ganz ans Ende. */
    public function sortKey(): string
    {
        $date = $this->due_at ?? $this->starts_at;

        if ($date === null) {
            return '9999-99-99 99:99';
        }

        $time = match (true) {
            $this->due_at !== null && $this->due_has_time => $this->due_at->format('H:i'),
            $this->starts_at !== null && $this->start_has_time => $this->starts_at->format('H:i'),
            default => '99:99',
        };

        return $date->format('Y-m-d').' '.$time;
    }

    /**
     * Gruppiert offene Todos in der Reihenfolge Überfällig, Heute, Geplant, Ohne Datum.
     * Leere Gruppen werden entfernt.
     *
     * @param  Collection<int, Todo>  $todos
     * @return Collection<string, Collection<int, Todo>>
     */
    public static function groupOpen(Collection $todos): Collection
    {
        $now = now();
        $sorted = $todos
            ->sortBy(fn (Todo $todo): string => $todo->sortKey().sprintf('%010d', $todo->id))
            ->values();

        return collect(array_keys(self::GROUP_LABELS))
            ->mapWithKeys(fn (string $group): array => [
                $group => $sorted->filter(fn (Todo $todo): bool => $todo->groupAt($now) === $group)->values(),
            ])
            ->filter(fn (Collection $items): bool => $items->isNotEmpty());
    }

    /**
     * Geplante (zukünftige) offene Todos, deren Termin (Fälligkeit, sonst Start)
     * spätestens am angegebenen Tag liegt – z. B. Ende der Woche oder des Monats.
     *
     * @param  Collection<int, Todo>  $upcoming  bereits sortierte Todos der Gruppe „Geplant“
     * @return Collection<int, Todo>
     */
    public static function plannedUntil(Collection $upcoming, CarbonInterface $until): Collection
    {
        $last = $until->copy()->endOfDay();

        return $upcoming
            ->filter(function (Todo $todo) use ($last): bool {
                $date = $todo->due_at ?? $todo->starts_at;

                return $date !== null && $date->lte($last);
            })
            ->values();
    }

    /**
     * Daten für das Bearbeiten-Modal (Alpine).
     *
     * @return array<string, mixed>
     */
    public function toFormData(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'start_date' => $this->starts_at?->format('Y-m-d') ?? '',
            'start_time' => $this->starts_at && $this->start_has_time ? $this->starts_at->format('H:i') : '',
            'due_date' => $this->due_at?->format('Y-m-d') ?? '',
            'due_time' => $this->due_at && $this->due_has_time ? $this->due_at->format('H:i') : '',
            'completed' => $this->isCompleted() ? '1' : '0',
        ];
    }
}
