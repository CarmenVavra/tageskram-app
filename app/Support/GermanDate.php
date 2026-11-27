<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Deutsche (österreichische) Datumsdarstellung ohne Abhängigkeit von ext-intl.
 */
final class GermanDate
{
    private const WEEKDAYS = ['Sonntag', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag'];

    private const WEEKDAYS_SHORT = ['So.', 'Mo.', 'Di.', 'Mi.', 'Do.', 'Fr.', 'Sa.'];

    private const MONTHS = ['Jänner', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'];

    private const MONTHS_SHORT = ['Jän.', 'Feb.', 'März', 'Apr.', 'Mai', 'Juni', 'Juli', 'Aug.', 'Sep.', 'Okt.', 'Nov.', 'Dez.'];

    /** „Donnerstag, 26. November“ */
    public static function long(CarbonInterface $date): string
    {
        return self::WEEKDAYS[$date->dayOfWeek].', '.$date->day.'. '.self::MONTHS[$date->month - 1];
    }

    /** „Do., 26. Nov.“ */
    public static function short(CarbonInterface $date): string
    {
        return self::WEEKDAYS_SHORT[$date->dayOfWeek].', '.$date->day.'. '.self::MONTHS_SHORT[$date->month - 1];
    }

    /** „November“ */
    public static function monthName(CarbonInterface $date): string
    {
        return self::MONTHS[$date->month - 1];
    }

    /** „November 2026“ */
    public static function monthYear(CarbonInterface $date): string
    {
        return self::monthName($date).' '.$date->year;
    }

    /** „Heute“ / „Morgen“ / „Gestern“ / „Do., 26. Nov.“ */
    public static function relative(CarbonInterface $date, bool $lower = false): string
    {
        $today = now()->startOfDay();
        $day = $date->copy()->startOfDay();

        $label = match (true) {
            $day->equalTo($today) => 'Heute',
            $day->equalTo($today->copy()->addDay()) => 'Morgen',
            $day->equalTo($today->copy()->subDay()) => 'Gestern',
            default => null,
        };

        if ($label === null) {
            return self::short($date);
        }

        return $lower ? mb_strtolower($label) : $label;
    }

    /** „Guten Morgen“ / „Guten Tag“ / „Guten Abend“ */
    public static function greeting(CarbonInterface $now): string
    {
        return match (true) {
            $now->hour < 11 => 'Guten Morgen',
            $now->hour < 18 => 'Guten Tag',
            default => 'Guten Abend',
        };
    }
}
