<?php

namespace App\Actions\Orders;

use App\Enums\KitchenStatus;
use App\Enums\PaymentStatus;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateCustomerOrderAction
{
    /**
     * @param  list<array{menu_item_id: int|string, quantity: int|string, notes?: string|null}>  $items
     */
    public function handle(RestaurantTable $table, array $items, ?string $customerNote = null): Order
    {
        if (! $table->is_active) {
            throw ValidationException::withMessages([
                'table' => 'Meja ini sedang tidak aktif untuk pemesanan.',
            ]);
        }

        $aggregated = [];
        foreach ($items as $entry) {
            $menuId = (int) $entry['menu_item_id'];
            $qty = (int) $entry['quantity'];
            if ($qty < 1) {
                continue;
            }
            if (! isset($aggregated[$menuId])) {
                $aggregated[$menuId] = [
                    'quantity' => 0,
                    'notes' => isset($entry['notes']) ? trim((string) $entry['notes']) : null,
                ];
            }
            $aggregated[$menuId]['quantity'] += $qty;
        }

        if ($aggregated === []) {
            throw ValidationException::withMessages([
                'items' => 'Keranjang pesanan tidak boleh kosong.',
            ]);
        }

        return DB::transaction(function () use ($table, $aggregated, $customerNote): Order {
            $menuItems = MenuItem::query()
                ->with('ingredients')
                ->whereIn('id', array_keys($aggregated))
                ->where('is_available', true)
                ->get()
                ->keyBy('id');

            if ($menuItems->count() !== count($aggregated)) {
                throw ValidationException::withMessages([
                    'items' => 'Beberapa menu tidak tersedia atau sudah habis.',
                ]);
            }

            $totalAmount = 0;
            $ingredientCostTotal = 0;
            $allRecipesAvailable = true;
            $linePayloads = [];

            foreach ($aggregated as $menuId => $entry) {
                /** @var MenuItem $menu */
                $menu = $menuItems->get($menuId);
                $subtotal = $menu->price * $entry['quantity'];
                $totalAmount += $subtotal;

                $ingredientCost = null;
                $ingredientsSnapshot = null;

                if ($menu->ingredients->isNotEmpty()) {
                    $ingredientCost = 0;
                    $ingredientsSnapshot = [];

                    foreach ($menu->ingredients as $ingredient) {
                        $ingredientLineCost = $ingredient->cost_per_portion * $entry['quantity'];
                        $ingredientCost += $ingredientLineCost;
                        $ingredientsSnapshot[] = [
                            'name' => $ingredient->name,
                            'amount_per_portion' => $ingredient->amount,
                            'amount_used' => number_format((float) $ingredient->amount * $entry['quantity'], 3, '.', ''),
                            'unit' => $ingredient->unit,
                            'cost_per_portion' => $ingredient->cost_per_portion,
                            'total_cost' => $ingredientLineCost,
                        ];
                    }

                    $ingredientCostTotal += $ingredientCost;
                } else {
                    $allRecipesAvailable = false;
                }

                $linePayloads[] = [
                    'menu_item_id' => $menu->id,
                    'item_name' => $menu->name,
                    'unit_price' => $menu->price,
                    'quantity' => $entry['quantity'],
                    'subtotal' => $subtotal,
                    'ingredient_cost_total' => $ingredientCost,
                    'ingredients_snapshot' => $ingredientsSnapshot,
                    'notes' => $entry['notes'] !== '' ? $entry['notes'] : null,
                ];
            }

            $order = Order::query()->create([
                'order_code' => Order::generateOrderCode(),
                'public_token' => Order::generatePublicToken(),
                'restaurant_table_id' => $table->id,
                'customer_note' => $customerNote !== null && trim($customerNote) !== '' ? trim($customerNote) : null,
                'payment_method' => null,
                'payment_status' => PaymentStatus::Unselected,
                'kitchen_status' => KitchenStatus::AwaitingPayment,
                'total_amount' => $totalAmount,
                'ingredient_cost_total' => $allRecipesAvailable ? $ingredientCostTotal : null,
                'ordered_at' => now(),
                'paid_at' => null,
            ]);

            $order->items()->createMany($linePayloads);

            return $order->load(['table', 'items']);
        });
    }
}
