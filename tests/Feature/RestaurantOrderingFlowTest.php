<?php

namespace Tests\Feature;

use App\Enums\KitchenStatus;
use App\Enums\MenuCategory;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestaurantOrderingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_scan_table_qr_and_pay_via_qris_into_kitchen_queue(): void
    {
        $table = RestaurantTable::factory()->create(['table_number' => 3, 'name' => 'Meja 3']);
        $nasiGoreng = MenuItem::factory()->create([
            'name' => 'Nasi Goreng',
            'category' => MenuCategory::Makanan,
            'price' => 25000,
        ]);
        $esTeh = MenuItem::factory()->create([
            'name' => 'Es Teh Manis',
            'category' => MenuCategory::Minuman,
            'price' => 8000,
        ]);

        $this->get(route('customer.menu', $table))
            ->assertOk()
            ->assertSee('Meja 3')
            ->assertSee('Nasi Goreng')
            ->assertSee('Es Teh Manis');

        $storeResponse = $this->post(route('customer.orders.store', $table), [
            'customer_note' => 'Pedas sedang',
            'items' => [
                ['menu_item_id' => $nasiGoreng->id, 'quantity' => 2],
                ['menu_item_id' => $esTeh->id, 'quantity' => 1],
            ],
        ]);

        $order = Order::query()->firstOrFail();
        $storeResponse->assertRedirect(route('customer.payment', ['table' => $table, 'order' => $order]));

        // Server-side total must be 2*25000 + 8000 = 58000
        $this->assertSame(58000, $order->total_amount);
        $this->assertSame(PaymentStatus::Unselected, $order->payment_status);

        $payResponse = $this->post(route('customer.payment.process', ['table' => $table, 'order' => $order]), [
            'payment_method' => 'qris',
        ]);

        $payResponse->assertRedirect(route('customer.status', ['table' => $table, 'order' => $order]));

        $order->refresh();
        $this->assertSame(PaymentMethod::Qris, $order->payment_method);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame(KitchenStatus::WaitingList, $order->kitchen_status);
        $this->assertNotNull($order->paid_at);

        $this->get(route('customer.status', ['table' => $table, 'order' => $order]))
            ->assertOk()
            ->assertSee('Pembayaran Berhasil!');
    }

    public function test_cash_order_waits_for_cashier_confirmation_and_enters_kitchen_ordered_by_paid_at(): void
    {
        $table1 = RestaurantTable::factory()->create(['table_number' => 1, 'name' => 'Meja 1']);
        $table5 = RestaurantTable::factory()->create(['table_number' => 5, 'name' => 'Meja 5']);
        $menu = MenuItem::factory()->create(['name' => 'Mie Ayam', 'price' => 22000]);
        $cashier = User::factory()->cashier()->create();
        $kitchen = User::factory()->kitchen()->create();

        // 10:00 -> Meja 5 creates cash order (unpaid yet)
        $this->travelTo(now()->setTime(10, 0, 0));
        $this->post(route('customer.orders.store', $table5), [
            'items' => [['menu_item_id' => $menu->id, 'quantity' => 1]],
        ]);
        $cashOrder = Order::query()->where('restaurant_table_id', $table5->id)->firstOrFail();
        $this->post(route('customer.payment.process', ['table' => $table5, 'order' => $cashOrder]), [
            'payment_method' => 'cash',
        ])->assertRedirect();

        $cashOrder->refresh();
        $this->assertSame(PaymentStatus::Pending, $cashOrder->payment_status);
        $this->assertSame(KitchenStatus::AwaitingPayment, $cashOrder->kitchen_status);
        $this->assertNull($cashOrder->paid_at);

        // Must NOT be in kitchen queue before cashier confirms
        $this->assertCount(0, Order::query()->activeKitchenQueue()->get());

        // 10:02 -> Meja 1 creates QRIS order and pays immediately
        $this->travelTo(now()->setTime(10, 2, 0));
        $this->post(route('customer.orders.store', $table1), [
            'items' => [['menu_item_id' => $menu->id, 'quantity' => 1]],
        ]);
        $qrisOrder = Order::query()->where('restaurant_table_id', $table1->id)->firstOrFail();
        $this->post(route('customer.payment.process', ['table' => $table1, 'order' => $qrisOrder]), [
            'payment_method' => 'qris',
        ])->assertRedirect();

        // 10:05 -> Cashier confirms Meja 5 cash order
        $this->travelTo(now()->setTime(10, 5, 0));
        $this->actingAs($cashier)
            ->post(route('cashier.orders.confirm', $cashOrder))
            ->assertRedirect();

        $cashOrder->refresh();
        $this->assertSame(PaymentStatus::Paid, $cashOrder->payment_status);
        $this->assertSame(KitchenStatus::WaitingList, $cashOrder->kitchen_status);
        $this->assertSame($cashier->id, $cashOrder->confirmed_by);
        $this->assertNotNull($cashOrder->paid_at);

        // Kitchen queue MUST sort by paid_at ASC: QRIS (10:02) first, Cash (10:05) second
        $queue = Order::query()->activeKitchenQueue()->get();
        $this->assertCount(2, $queue);
        $this->assertSame($qrisOrder->id, $queue[0]->id);
        $this->assertSame($cashOrder->id, $queue[1]->id);

        // Kitchen advances QRIS order through WaitingList -> Processing -> Ready
        $this->actingAs($kitchen)->post(route('kitchen.orders.advance', $qrisOrder))->assertRedirect();
        $this->assertSame(KitchenStatus::Processing, $qrisOrder->fresh()->kitchen_status);

        $this->actingAs($kitchen)->post(route('kitchen.orders.advance', $qrisOrder))->assertRedirect();
        $this->assertSame(KitchenStatus::Ready, $qrisOrder->fresh()->kitchen_status);

        $this->actingAs($kitchen)->get(route('kitchen.index'))
            ->assertOk()
            ->assertSee('Menunggu konfirmasi kasir apakah sudah diantar.')
            ->assertDontSee('Tandai Selesai');
        $this->assertSame(KitchenStatus::Ready, $qrisOrder->fresh()->kitchen_status);
        $this->assertTrue(Order::query()->activeKitchenQueue()->whereKey($qrisOrder->id)->exists());

        $this->actingAs($cashier)->get(route('cashier.index'))
            ->assertOk()
            ->assertSee('Pesanan Meja 1 ('.$qrisOrder->order_code.') siap diantar.')
            ->assertSee('Selesai Diantar');
        $this->actingAs($cashier)->getJson(route('cashier.feed'))
            ->assertOk()
            ->assertJsonPath('ready_for_delivery_orders.0.table_name', 'Meja 1')
            ->assertJsonPath('ready_for_delivery_orders.0.order_code', $qrisOrder->order_code);

        $this->actingAs($kitchen)->postJson(route('cashier.orders.complete-delivery', $qrisOrder))
            ->assertForbidden();
        $this->actingAs($cashier)->postJson(route('cashier.orders.complete-delivery', $qrisOrder))
            ->assertOk()
            ->assertJsonPath('kitchen_status', KitchenStatus::Completed->value);
        $this->actingAs($cashier)->postJson(route('cashier.orders.complete-delivery', $qrisOrder))
            ->assertUnprocessable();
        $this->assertSame(KitchenStatus::Completed, $qrisOrder->fresh()->kitchen_status);
        $this->assertNotNull($qrisOrder->fresh()->completed_at);

        // Only cashOrder remains in active queue as #1
        $remaining = Order::query()->activeKitchenQueue()->get();
        $this->assertCount(1, $remaining);
        $this->assertSame($cashOrder->id, $remaining[0]->id);
    }

    public function test_role_boundaries_and_table_token_security_are_enforced(): void
    {
        $table1 = RestaurantTable::factory()->create(['table_number' => 1]);
        $table2 = RestaurantTable::factory()->create(['table_number' => 2]);
        $orderTable1 = Order::factory()->pendingCash()->create(['restaurant_table_id' => $table1->id]);
        $cashier = User::factory()->cashier()->create();
        $kitchen = User::factory()->kitchen()->create();

        // Guest cannot access cashier or kitchen
        $this->get(route('cashier.index'))->assertRedirect(route('login'));
        $this->get(route('kitchen.index'))->assertRedirect(route('login'));

        // Kitchen cannot access cashier routes or confirm cash payment
        $this->actingAs($kitchen)->get(route('cashier.index'))->assertForbidden();
        $this->actingAs($kitchen)->post(route('cashier.orders.confirm', $orderTable1))->assertForbidden();

        // Cashier cannot access kitchen routes or advance cooking status
        $this->actingAs($cashier)->get(route('kitchen.index'))->assertForbidden();
        $this->actingAs($cashier)->post(route('kitchen.orders.advance', $orderTable1))->assertForbidden();
        $this->actingAs($cashier)->postJson(route('cashier.orders.complete-delivery', $orderTable1))->assertUnprocessable();

        // Customer cannot view table 1's order via table 2's QR URL
        $this->get(route('customer.status', ['table' => $table2, 'order' => $orderTable1]))->assertNotFound();

        // Regenerating QR token invalidates old token URL
        $oldUrl = route('customer.menu', $table1);
        $this->actingAs($cashier)->post(route('cashier.tables.regenerate', $table1))->assertRedirect();
        $this->get($oldUrl)->assertNotFound();
        $this->get(route('customer.menu', $table1->fresh()))->assertOk();
    }

    public function test_all_role_uis_render_cleanly_for_their_respective_roles(): void
    {
        $table = RestaurantTable::factory()->create(['table_number' => 2, 'name' => 'Meja 2']);
        $order = Order::factory()->pendingCash()->create(['restaurant_table_id' => $table->id]);
        $paidOrder = Order::factory()->create(['restaurant_table_id' => $table->id]);

        $cashier = User::factory()->cashier()->create();
        $kitchen = User::factory()->kitchen()->create();

        $this->get(route('login'))->assertOk()->assertSee('Portal Staff');

        $this->actingAs($cashier)->get(route('cashier.index'))
            ->assertOk()
            ->assertSee($order->order_code);
        $this->actingAs($cashier)->get(route('cashier.history'))
            ->assertOk()
            ->assertSee($paidOrder->order_code);
        $this->actingAs($cashier)->get(route('cashier.tables'))
            ->assertOk()
            ->assertSee('Meja 2');
        $this->actingAs($cashier)->getJson(route('cashier.feed'))
            ->assertOk()
            ->assertJsonStructure(['stats', 'orders', 'ready_for_delivery_orders']);

        $this->actingAs($kitchen)->get(route('kitchen.index'))
            ->assertOk()
            ->assertSee($paidOrder->order_code);
        $this->actingAs($kitchen)->get(route('kitchen.history'))->assertOk();
        $this->actingAs($kitchen)->getJson(route('kitchen.feed'))
            ->assertOk()
            ->assertJsonStructure(['counts', 'orders']);
    }
}
