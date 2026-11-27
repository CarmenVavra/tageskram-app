<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Geldbeträge werden intern als Cent-Integer geführt (keine Floating-Point-Fehler).
 */
final class Money
{
    /**
     * Wandelt eine Benutzereingabe („4,18“, „1.234,50“, „€ 12.5“) in Cent um.
     * Liefert null, wenn die Eingabe kein gültiger positiver Betrag ist.
     */
    public static function parse(mixed $input): ?int
    {
        if (is_int($input)) {
            return $input > 0 ? $input * 100 : null;
        }

        $value = preg_replace('/[€\s\x{00A0}]/u', '', (string) $input) ?? '';

        if ($value === '') {
            return null;
        }

        if (str_contains($value, ',')) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        }

        if (! preg_match('/^\d+(\.\d+)?$/', $value)) {
            return null;
        }

        [$whole, $fraction] = array_pad(explode('.', $value, 2), 2, '');
        $fraction = str_pad($fraction, 3, '0');
        $cents = (int) $whole * 100 + (int) substr($fraction, 0, 2);

        // kaufmännisch auf Cent runden
        if ((int) $fraction[2] >= 5) {
            $cents++;
        }

        return $cents > 0 ? $cents : null;
    }

    /**
     * Formatiert Cent als „€ 1.234,50“ (de-AT).
     */
    public static function format(int $cents): string
    {
        return '€ '.number_format(abs($cents) / 100, 2, ',', '.');
    }

    /**
     * Wie format(), aber mit echtem Minuszeichen (U+2212) bei negativen Werten.
     */
    public static function signed(int $cents): string
    {
        return ($cents < 0 ? '− ' : '').self::format($cents);
    }

    /**
     * Eingabewert für Formulare („4,18“).
     */
    public static function input(?int $cents): string
    {
        return $cents === null ? '' : number_format($cents / 100, 2, ',', '');
    }
}
