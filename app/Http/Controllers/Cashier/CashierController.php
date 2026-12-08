<?php

namespace App\Http\Controllers\Cashier;

use App\Actions\Orders\ConfirmCashPaymentAction;
use App\Actions\Orders\CompleteOrderDeliveryAction;
use App\Enums\KitchenStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Services\QrCodeGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CashierController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->string('filter')->toString();
        if (! in_array($filter, ['all', 'qris', 'cash', 'pending'], true)) {
            $filter = 'all';
        }

        $data = $this->buildDashboardData($filter);

        return view('cashier.index', $data);
    }

    public function feed(Request $request): JsonResponse
    {
        $filter = $request->string('filter')->toString();
        if (! in_array($filter, ['all', 'qris', 'cash', 'pending'], true)) {
            $filter = 'all';
        }

        $data = $this->buildDashboardData($filter);

        return response()->json([
            'stats' => $data['stats'],
            'ready_for_delivery_orders' => $data['readyForDeliveryOrders']->map(fn (Order $order): array => [
                'order_code' => $order->order_code,
                'table_name' => $order->table->name,
            ])->values(),
            'orders' => $data['orders']->map(fn (Order $order): array => [
                'id' => $order->id,
                'public_token' => $order->public_token,
                'order_code' => $order->order_code,
                'table_number' => $order->table->table_number,
                'table_name' => $order->table->name,
                'items_summary' => $order->itemsSummary(),
                'total_formatted' => $order->formattedTotal(),
                'ingredient_cost_formatted' => $order->formattedIngredientCost(),
                'payment_method' => $order->payment_method?->value,
                'payment_method_label' => $order->payment_method?->label(),
                'payment_status' => $order->payment_status->value,
                'payment_status_label' => $order->payment_status->label(),
                'kitchen_status' => $order->kitchen_status->value,
                'kitchen_status_label' => $order->kitchen_status->label(),
                'ordered_time' => $order->ordered_at->format('H:i'),
                'paid_time' => $order->paid_at?->format('H:i'),
                'customer_note' => $order->customer_note,
                'confirm_url' => route('cashier.orders.confirm', $order),
                'complete_delivery_url' => route('cashier.orders.complete-delivery', $order),
                'cancel_url' => route('cashier.orders.cancel', $order),
            ])->values(),
        ]);
    }

    public function completeDelivery(
        Request $request,
        Order $order,
        CompleteOrderDeliveryAction $action,
    ): RedirectResponse|JsonResponse {
        Gate::authorize('completeDelivery', $order);

        $completedOrder = $action->handle($order);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => "Pesanan {$completedOrder->order_code} dari {$completedOrder->table->name} selesai diantar.",
                'kitchen_status' => $completedOrder->kitchen_status->value,
            ]);
        }

        return back()->with(
            'success',
            "Pesanan {$completedOrder->order_code} dari {$completedOrder->table->name} selesai diantar.",
        );
    }

    public function confirmPayment(
        Request $request,
        Order $order,
        ConfirmCashPaymentAction $action,
    ): RedirectResponse|JsonResponse {
        Gate::authorize('confirmCashPayment', $order);

        $confirmedOrder = $action->handle($order, $request->user());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => "Pembayaran tunai {$confirmedOrder->order_code} berhasil dikonfirmasi.",
                'order_code' => $confirmedOrder->order_code,
            ]);
        }

        return back()->with(
            'success',
            "Pembayaran tunai {$confirmedOrder->order_code} (Meja {$confirmedOrder->table->table_number}) berhasil dikonfirmasi dan masuk ke Waiting List dapur.",
        );
    }

    public function cancelOrder(Request $request, Order $order): RedirectResponse|JsonResponse
    {
        Gate::authorize('cancelPendingOrder', $order);

        DB::transaction(function () use ($order): void {
            /** @var Order $locked */
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->payment_status === PaymentStatus::Pending || $locked->payment_status === PaymentStatus::Unselected) {
                $locked->update([
                    'payment_status' => PaymentStatus::Cancelled,
                    'kitchen_status' => KitchenStatus::Cancelled,
                ]);
            }
        });

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Pesanan dibatalkan.']);
        }

        return back()->with('success', "Pesanan {$order->order_code} dibatalkan.");
    }

    public function history(): View
    {
        $orders = Order::query()
            ->with(['table', 'items', 'confirmedBy'])
            ->where('payment_status', PaymentStatus::Paid)
            ->orderByDesc('paid_at')
            ->paginate(20);

        $todayTotal = (int) Order::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->whereDate('paid_at', today())
            ->sum('total_amount');

        $todayCount = Order::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->whereDate('paid_at', today())
            ->count();

        return view('cashier.history', [
            'orders' => $orders,
            'todayTotal' => $todayTotal,
            'todayCount' => $todayCount,
        ]);
    }

    public function tables(QrCodeGenerator $qrGenerator): View
    {
        $tables = RestaurantTable::query()
            ->orderBy('table_number')
            ->get()
            ->map(function (RestaurantTable $table) use ($qrGenerator): array {
                return [
                    'table' => $table,
                    'url' => $table->orderUrl(),
                    'qr_svg' => $qrGenerator->toSvg($table->orderUrl(), 170, '#2D211B', '#FFFFFF'),
                ];
            });

        return view('cashier.tables', [
            'tables' => $tables,
        ]);
    }

    public function toggleTable(RestaurantTable $table): RedirectResponse
    {
        $table->update(['is_active' => ! $table->is_active]);

        $stateLabel = $table->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "{$table->name} berhasil {$stateLabel}.");
    }

    public function regenerateQr(RestaurantTable $table): RedirectResponse
    {
        $table->update([
            'qr_token' => RestaurantTable::generateUniqueToken(),
        ]);

        return back()->with('success', "Token QR {$table->name} berhasil diperbarui. Kode QR lama tidak lagi berlaku.");
    }

    /**
     * @return array<string, mixed>
     */
    private function buildDashboardData(string $filter): array
    {
        $readyForDeliveryOrders = Order::query()
            ->paid()
            ->where('kitchen_status', KitchenStatus::Ready)
            ->with('table')
            ->orderBy('ready_at')
            ->orderBy('id')
            ->get();

        $baseQuery = Order::query()
            ->with(['table', 'items'])
            ->whereIn('payment_status', [PaymentStatus::Pending, PaymentStatus::Paid])
            ->where('kitchen_status', '!=', KitchenStatus::Completed);

        if ($filter === 'qris') {
            $baseQuery->where('payment_method', PaymentMethod::Qris);
        } elseif ($filter === 'cash') {
            $baseQuery->where('payment_method', PaymentMethod::Cash);
        } elseif ($filter === 'pending') {
            $baseQuery->pendingCashConfirmation();
        }

        $orders = $baseQuery
            ->orderByRaw("CASE WHEN payment_status = 'pending' THEN 0 ELSE 1 END ASC")
            ->orderByRaw('COALESCE(paid_at, ordered_at) ASC')
            ->orderBy('id')
            ->get();

        $pendingCashCount = Order::query()->pendingCashConfirmation()->count();
        $qrisPaidToday = Order::query()
            ->where('payment_method', PaymentMethod::Qris)
            ->where('payment_status', PaymentStatus::Paid)
            ->whereDate('paid_at', today())
            ->count();
        $cashPaidToday = Order::query()
            ->where('payment_method', PaymentMethod::Cash)
            ->where('payment_status', PaymentStatus::Paid)
            ->whereDate('paid_at', today())
            ->count();
        $todayRevenue = (int) Order::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->whereDate('paid_at', today())
            ->sum('total_amount');

        return [
            'filter' => $filter,
            'orders' => $orders,
            'readyForDeliveryOrders' => $readyForDeliveryOrders,
            'stats' => [
                'pending_cash_count' => $pendingCashCount,
                'qris_paid_today' => $qrisPaidToday,
                'cash_paid_today' => $cashPaidToday,
                'today_revenue_formatted' => 'Rp'.number_format($todayRevenue, 0, ',', '.'),
            ],
        ];
    }
}
