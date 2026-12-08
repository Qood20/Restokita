<?php

namespace App\Actions\Orders;

use App\Enums\KitchenStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConfirmCashPaymentAction
{
    public function handle(Order $order, User $cashier): Order
    {
        return DB::transaction(function () use ($order, $cashier): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_method !== PaymentMethod::Cash) {
                throw ValidationException::withMessages([
                    'order' => 'Hanya pesanan tunai yang memerlukan konfirmasi kasir.',
                ]);
            }

            if ($lockedOrder->payment_status !== PaymentStatus::Pending) {
                throw ValidationException::withMessages([
                    'order' => 'Status pembayaran pesanan ini sudah diproses sebelumnya.',
                ]);
            }

            $now = now();
            $lockedOrder->update([
                'payment_status' => PaymentStatus::Paid,
                'kitchen_status' => KitchenStatus::WaitingList,
                'paid_at' => $now,
                'confirmed_at' => $now,
                'confirmed_by' => $cashier->id,
            ]);

            return $lockedOrder->refresh()->load(['table', 'items']);
        });
    }
}
