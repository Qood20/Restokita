<?php

namespace App\Enums;

enum UserRole: string
{
    case Cashier = 'cashier';
    case Kitchen = 'kitchen';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Cashier => 'Kasir',
            self::Kitchen => 'Dapur',
            self::Admin => 'Admin',
        };
    }

    public function homeRoute(): string
    {
        return match ($this) {
            self::Cashier => 'cashier.index',
            self::Kitchen => 'kitchen.index',
            self::Admin => 'cashier.index',
        };
    }
}
