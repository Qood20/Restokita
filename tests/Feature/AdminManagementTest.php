<?php

namespace Tests\Feature;

use App\Enums\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_table_with_an_automatic_qr_token(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.tables.store'), [
                'table_number' => 11,
                'capacity' => 4,
            ])
            ->assertRedirect(route('admin.tables.index'));

        $table = RestaurantTable::query()->where('table_number', 11)->firstOrFail();

        $this->assertSame('Meja 11', $table->name);
        $this->assertSame(32, strlen($table->qr_token));
        $this->assertTrue($table->is_active);

        $this->actingAs($admin)
            ->get(route('admin.tables.index'))
            ->assertOk()
            ->assertSee('Meja 11')
            ->assertSee('<svg', false);

        $this->actingAs($admin)
            ->get(route('admin.menu-items.create'))
            ->assertOk()
            ->assertSee('Bahan per porsi')
            ->assertSee('Tambah Bahan');
    }

    public function test_admin_login_redirects_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.index'));

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Dashboard Admin');
    }

    public function test_non_admin_cannot_open_admin_pages(): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($cashier)
            ->get(route('admin.index'))
            ->assertForbidden();

        $this->actingAs($cashier)
            ->get(route('admin.orders.history'))
            ->assertForbidden();
    }

    public function test_admin_can_view_order_history_and_ingredient_costs_in_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();
        $table = RestaurantTable::factory()->create();
        $menuItem = MenuItem::factory()->create();
        $order = Order::factory()->create([
            'restaurant_table_id' => $table->id,
            'ingredient_cost_total' => 9500,
        ]);
        $order->items()->create([
            'menu_item_id' => $menuItem->id,
            'item_name' => $menuItem->name,
            'unit_price' => 25000,
            'quantity' => 1,
            'subtotal' => 25000,
            'ingredient_cost_total' => 9500,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee(route('admin.orders.history'))
            ->assertDontSee(route('cashier.history'));

        $this->actingAs($admin)
            ->get(route('admin.orders.history'))
            ->assertOk()
            ->assertSee('Riwayat Pesanan & Biaya')
            ->assertSee($order->order_code)
            ->assertSee('Rp9.500')
            ->assertSee(route('admin.orders.history'))
            ->assertDontSee(route('cashier.history'));
    }

    public function test_admin_can_create_a_menu_with_up_to_four_recipe_ingredients(): void
    {
        $admin = User::factory()->admin()->create();
        $ingredients = [];

        for ($number = 1; $number <= 5; $number++) {
            $ingredients[] = [
                'name' => 'Bahan '.$number,
                'amount' => 10,
                'unit' => 'gram',
                'cost_per_portion' => 1000,
            ];
        }

        $this->actingAs($admin)
            ->post(route('admin.menu-items.store'), [
                'name' => 'Nasi Goreng Uji',
                'category' => MenuCategory::Makanan->value,
                'price' => 25000,
                'ingredients' => $ingredients,
            ])
            ->assertSessionHasErrors('ingredients');

        $this->assertDatabaseMissing('menu_items', ['name' => 'Nasi Goreng Uji']);

        $ingredients = array_slice($ingredients, 0, 4);

        $this->actingAs($admin)
            ->post(route('admin.menu-items.store'), [
                'name' => 'Nasi Goreng Uji',
                'category' => MenuCategory::Makanan->value,
                'price' => 25000,
                'ingredients' => $ingredients,
            ])
            ->assertRedirect(route('admin.menu-items.index'));

        $menuItem = MenuItem::query()->where('name', 'Nasi Goreng Uji')->with('ingredients')->firstOrFail();

        $this->assertCount(4, $menuItem->ingredients);
        $this->assertSame(4000, $menuItem->recipeCostPerPortion());

        $this->actingAs($admin)
            ->get(route('admin.menu-items.index'))
            ->assertOk()
            ->assertSee('Nasi Goreng Uji')
            ->assertSee('Biaya bahan/porsi');
    }

    public function test_order_saves_ingredient_cost_and_recipe_snapshot_at_order_time(): void
    {
        $table = RestaurantTable::factory()->create();
        $menuItem = MenuItem::factory()->create([
            'category' => MenuCategory::Makanan,
            'price' => 25000,
        ]);
        $menuItem->ingredients()->createMany([
            ['name' => 'Nasi', 'amount' => 200, 'unit' => 'gram', 'cost_per_portion' => 3000],
            ['name' => 'Telur', 'amount' => 1, 'unit' => 'butir', 'cost_per_portion' => 2500],
            ['name' => 'Ayam', 'amount' => 50, 'unit' => 'gram', 'cost_per_portion' => 4000],
        ]);

        $this->post(route('customer.orders.store', $table), [
            'items' => [['menu_item_id' => $menuItem->id, 'quantity' => 2]],
        ])->assertRedirect();

        $order = Order::query()->with('items')->firstOrFail();
        $orderItem = $order->items()->firstOrFail();

        $this->assertSame(50000, $order->total_amount);
        $this->assertSame(19000, $order->ingredient_cost_total);
        $this->assertSame(19000, $orderItem->ingredient_cost_total);
        $this->assertSame('400.000', $orderItem->ingredients_snapshot[0]['amount_used']);
        $this->assertSame(3000, $orderItem->ingredients_snapshot[0]['cost_per_portion']);

        $menuItem->ingredients()->where('name', 'Nasi')->update(['cost_per_portion' => 10000]);

        $this->assertSame(19000, $order->fresh()->ingredient_cost_total);
        $this->assertSame(3000, $orderItem->fresh()->ingredients_snapshot[0]['cost_per_portion']);
    }

    public function test_order_cost_is_unknown_when_any_menu_has_no_recipe(): void
    {
        $table = RestaurantTable::factory()->create();
        $menuItem = MenuItem::factory()->create();

        $this->post(route('customer.orders.store', $table), [
            'items' => [['menu_item_id' => $menuItem->id, 'quantity' => 1]],
        ])->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->assertNull($order->ingredient_cost_total);
        $this->assertNull($order->items()->firstOrFail()->ingredient_cost_total);
    }
}
