<?php

namespace App\Enums;

enum KitchenStatus: string
{
    case AwaitingPayment = 'awaiting_payment';
    case WaitingList = 'waiting_list';
    case Processing = 'processing';
    case Ready = 'ready';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::AwaitingPayment => 'Menunggu Pembayaran',
            self::WaitingList => 'Waiting List',
            self::Processing => 'Diproses',
            self::Ready => 'Siap Diantar',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function nextStatus(): ?self
    {
        return match ($this) {
            self::WaitingList => self::Processing,
            self::Processing => self::Ready,
            default => null,
        };
    }

    public function nextActionLabel(): ?string
    {
        return match ($this) {
            self::WaitingList => 'Mulai Masak',
            self::Processing => 'Siap Diantar',
            default => null,
        };
    }
}
