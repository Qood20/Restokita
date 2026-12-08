<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unselected = 'unselected';
    case Pending = 'pending';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Unselected => 'Pilih Pembayaran',
            self::Pending => 'Menunggu Konfirmasi',
            self::Paid => 'Lunas',
            self::Cancelled => 'Dibatalkan',
        };
    }
}
