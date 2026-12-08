<?php

namespace App\Enums;

enum MenuCategory: string
{
    case Makanan = 'makanan';
    case Minuman = 'minuman';

    public function label(): string
    {
        return match ($this) {
            self::Makanan => 'Makanan',
            self::Minuman => 'Minuman',
        };
    }
}
