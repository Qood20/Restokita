<?php

namespace Database\Factories;

use App\Enums\KitchenStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_code' => 'RK-'.now()->format('ymd').'-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'public_token' => Str::random(40),
            'restaurant_table_id' => RestaurantTable::factory(),
            'customer_note' => null,
            'payment_method' => PaymentMethod::Qris,
            'payment_status' => PaymentStatus::Paid,
            'kitchen_status' => KitchenStatus::WaitingList,
            'total_amount' => 25000,
            'ordered_at' => now(),
            'paid_at' => now(),
        ];
    }

    public function pendingCash(): static
    {
        return $this->state(fn (array $attributes): array => [
            'payment_method' => PaymentMethod::Cash,
            'payment_status' => PaymentStatus::Pending,
            'kitchen_status' => KitchenStatus::AwaitingPayment,
            'paid_at' => null,
        ]);
    }
}
