<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    /**
     * @return array<string, array{0: mixed, 1: int|null}>
     */
    public static function inputs(): array
    {
        return [
            'Komma' => ['4,18', 418],
            'Punkt als Dezimaltrenner' => ['12.5', 1250],
            'Tausenderpunkt mit Komma' => ['1.234,50', 123450],
            'Euro-Zeichen und Leerzeichen' => ['€ 2 480,00', 248000],
            'Rundung auf Cent' => ['0,005', 1],
            'Ganzzahl' => ['78', 7800],
            'int' => [50, 5000],
            'leer' => ['', null],
            'null' => [null, null],
            'null Euro' => ['0,00', null],
            'negativ' => ['-5', null],
            'Text' => ['abc', null],
        ];
    }

    #[DataProvider('inputs')]
    public function test_parse(mixed $input, ?int $expected): void
    {
        $this->assertSame($expected, Money::parse($input));
    }

    public function test_format(): void
    {
        $this->assertSame('€ 1.234,50', Money::format(123450));
        $this->assertSame('€ 0,08', Money::format(8));
        $this->assertSame('− € 14,60', Money::signed(-1460));
        $this->assertSame('€ 14,60', Money::signed(1460));
        $this->assertSame('4,18', Money::input(418));
        $this->assertSame('', Money::input(null));
    }
}
