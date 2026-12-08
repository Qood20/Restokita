<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Qris = 'qris';
    case Cash = 'cash';

    public function label(): string
    {
        return match ($this) {
            self::Qris => 'QRIS',
            self::Cash => 'Tunai',
        };
    }
}
