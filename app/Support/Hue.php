<?php

declare(strict_types=1);

namespace App\Support;

final class Hue
{
    public static function forCategory(?string $category): int
    {
        return (int) (config('tageskram.category_hues.'.$category) ?? 200);
    }
}
