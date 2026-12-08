<?php

namespace App\Actions\Orders;

use App\Enums\KitchenStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompleteOrderDeliveryAction
{
    public function handle(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status !== PaymentStatus::Paid || $lockedOrder->kitchen_status !== KitchenStatus::Ready) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan hanya dapat diselesaikan setelah dapur menandainya siap diantar.',
                ]);
            }

            $lockedOrder->update([
                'kitchen_status' => KitchenStatus::Completed,
                'completed_at' => now(),
            ]);

            return $lockedOrder->refresh()->load(['table', 'items']);
        });
    }
}
