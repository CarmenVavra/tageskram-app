<?php

declare(strict_types=1);

namespace App\Enums;

enum TransactionType: string
{
    case Income = 'income';
    case Expense = 'expense';

    public function label(): string
    {
        return match ($this) {
            self::Income => 'Einnahme',
            self::Expense => 'Ausgabe',
        };
    }

    /**
     * @return list<string>
     */
    public function categories(): array
    {
        return config('tageskram.categories.'.$this->value, []);
    }
}
