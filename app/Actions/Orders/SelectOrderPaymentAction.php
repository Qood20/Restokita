<?php

namespace App\Actions\Orders;

use App\Enums\KitchenStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SelectOrderPaymentAction
{
    public function handle(Order $order, PaymentMethod $method): Order
    {
        return DB::transaction(function () use ($order, $method): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status === PaymentStatus::Paid) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Pesanan ini sudah dibayar.',
                ]);
            }

            if ($lockedOrder->payment_status === PaymentStatus::Cancelled) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Pesanan ini sudah dibatalkan.',
                ]);
            }

            if ($method === PaymentMethod::Qris) {
                $now = now();
                $lockedOrder->update([
                    'payment_method' => PaymentMethod::Qris,
                    'payment_status' => PaymentStatus::Paid,
                    'kitchen_status' => KitchenStatus::WaitingList,
                    'paid_at' => $now,
                    'confirmed_at' => $now,
                ]);
            } else {
                $lockedOrder->update([
                    'payment_method' => PaymentMethod::Cash,
                    'payment_status' => PaymentStatus::Pending,
                    'kitchen_status' => KitchenStatus::AwaitingPayment,
                    'paid_at' => null,
                ]);
            }

            return $lockedOrder->refresh()->load(['table', 'items']);
        });
    }
}
