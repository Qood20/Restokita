<?php

namespace App\Actions\Orders;

use App\Enums\KitchenStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdvanceKitchenOrderAction
{
    public function handle(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status !== PaymentStatus::Paid) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan belum lunas dan belum dapat diproses oleh dapur.',
                ]);
            }

            $nextStatus = $lockedOrder->kitchen_status->nextStatus();
            if ($nextStatus === null) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan sudah berada pada tahap akhir.',
                ]);
            }

            $updates = ['kitchen_status' => $nextStatus];
            $now = now();

            if ($nextStatus === KitchenStatus::Processing) {
                $updates['cooking_started_at'] = $now;
            } elseif ($nextStatus === KitchenStatus::Ready) {
                $updates['ready_at'] = $now;
            } elseif ($nextStatus === KitchenStatus::Completed) {
                $updates['completed_at'] = $now;
            }

            $lockedOrder->update($updates);

            return $lockedOrder->refresh()->load(['table', 'items']);
        });
    }
}
