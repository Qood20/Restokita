<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Orders\CreateCustomerOrderAction;
use App\Actions\Orders\SelectOrderPaymentAction;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\SelectPaymentRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Services\QrCodeGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderingController extends Controller
{
    public function menu(Request $request, RestaurantTable $table): View
    {
        if (! $table->is_active) {
            return view('customer.table-inactive', ['table' => $table]);
        }

        $menuItems = MenuItem::query()
            ->available()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $recentOrder = null;
        $recentToken = $request->session()->get("table_active_order_{$table->id}");
        if (is_string($recentToken)) {
            $recentOrder = Order::query()
                ->where('public_token', $recentToken)
                ->where('restaurant_table_id', $table->id)
                ->first();
        }

        $menuCatalog = $menuItems->mapWithKeys(fn (MenuItem $item): array => [
            $item->id => [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
            ],
        ]);

        return view('customer.menu', [
            'table' => $table,
            'menuItems' => $menuItems,
            'menuCatalog' => $menuCatalog,
            'recentOrder' => $recentOrder,
        ]);
    }

    public function storeOrder(
        StoreOrderRequest $request,
        RestaurantTable $table,
        CreateCustomerOrderAction $action,
    ): RedirectResponse {
        $validated = $request->validated();

        $order = $action->handle(
            table: $table,
            items: $validated['items'],
            customerNote: $validated['customer_note'] ?? null,
        );

        $request->session()->put("table_active_order_{$table->id}", $order->public_token);

        return redirect()->route('customer.payment', [
            'table' => $table,
            'order' => $order,
        ]);
    }

    public function payment(RestaurantTable $table, Order $order, QrCodeGenerator $qrGenerator): View|RedirectResponse
    {
        abort_if($order->restaurant_table_id !== $table->id, 404);

        if ($order->payment_status === PaymentStatus::Paid || $order->payment_status === PaymentStatus::Pending) {
            return redirect()->route('customer.status', [
                'table' => $table,
                'order' => $order,
            ]);
        }

        $order->load(['items', 'table']);

        $qrisPayload = "RESTOKITA|{$order->order_code}|MEJA{$table->table_number}|IDR{$order->total_amount}";
        $qrisSvg = $qrGenerator->toSvg($qrisPayload, 200, '#2D211B', '#FFFFFF');

        return view('customer.payment', [
            'table' => $table,
            'order' => $order,
            'qrisSvg' => $qrisSvg,
        ]);
    }

    public function processPayment(
        SelectPaymentRequest $request,
        RestaurantTable $table,
        Order $order,
        SelectOrderPaymentAction $action,
    ): RedirectResponse {
        abort_if($order->restaurant_table_id !== $table->id, 404);

        $method = PaymentMethod::from($request->validated('payment_method'));
        $updatedOrder = $action->handle($order, $method);

        $request->session()->put("table_active_order_{$table->id}", $updatedOrder->public_token);

        return redirect()
            ->route('customer.status', [
                'table' => $table,
                'order' => $updatedOrder,
            ])
            ->with('payment_notification', $method->value);
    }

    public function status(Request $request, RestaurantTable $table, Order $order): View
    {
        abort_if($order->restaurant_table_id !== $table->id, 404);

        $order->load(['items', 'table']);

        return view('customer.status', [
            'table' => $table,
            'order' => $order,
            'queuePosition' => $order->queuePosition(),
            'paymentNotification' => $request->session()->get('payment_notification'),
        ]);
    }

    public function statusJson(RestaurantTable $table, Order $order): JsonResponse
    {
        abort_if($order->restaurant_table_id !== $table->id, 404);

        return response()->json([
            'order_code' => $order->order_code,
            'payment_method' => $order->payment_method?->value,
            'payment_method_label' => $order->payment_method?->label(),
            'payment_status' => $order->payment_status->value,
            'payment_status_label' => $order->payment_status->label(),
            'kitchen_status' => $order->kitchen_status->value,
            'kitchen_status_label' => $order->kitchen_status->label(),
            'paid_at' => $order->paid_at?->format('H:i:s'),
            'queue_position' => $order->queuePosition(),
        ]);
    }
}
