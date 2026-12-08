<?php

namespace App\Http\Controllers\Kitchen;

use App\Actions\Orders\AdvanceKitchenOrderAction;
use App\Enums\KitchenStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function index(): View
    {
        $queue = $this->buildQueueData();

        return view('kitchen.index', $queue);
    }

    public function feed(): JsonResponse
    {
        $queue = $this->buildQueueData();

        return response()->json([
            'counts' => $queue['counts'],
            'orders' => $queue['orders']->values()->map(fn (Order $order, int $index): array => [
                'queue_number' => $index + 1,
                'id' => $order->id,
                'public_token' => $order->public_token,
                'order_code' => $order->order_code,
                'table_number' => $order->table->table_number,
                'table_name' => $order->table->name,
                'items' => $order->items->map(fn ($item): array => [
                    'name' => $item->item_name,
                    'quantity' => $item->quantity,
                    'notes' => $item->notes,
                ])->values(),
                'items_summary' => $order->itemsSummary(),
                'customer_note' => $order->customer_note,
                'payment_method' => $order->payment_method?->value,
                'payment_method_label' => $order->payment_method?->label(),
                'paid_time' => $order->paid_at?->format('H:i:s'),
                'paid_short' => $order->paid_at?->format('H:i'),
                'kitchen_status' => $order->kitchen_status->value,
                'kitchen_status_label' => $order->kitchen_status->label(),
                'next_action_label' => $order->kitchen_status->nextActionLabel(),
                'advance_url' => route('kitchen.orders.advance', $order),
            ]),
        ]);
    }

    public function advanceStatus(
        Request $request,
        Order $order,
        AdvanceKitchenOrderAction $action,
    ): RedirectResponse|JsonResponse {
        Gate::authorize('advanceKitchenStatus', $order);

        $updatedOrder = $action->handle($order);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => "Pesanan {$updatedOrder->order_code} diperbarui menjadi {$updatedOrder->kitchen_status->label()}.",
                'kitchen_status' => $updatedOrder->kitchen_status->value,
            ]);
        }

        return back()->with(
            'success',
            "Pesanan Meja {$updatedOrder->table->table_number} ({$updatedOrder->order_code}) diperbarui ke status: {$updatedOrder->kitchen_status->label()}.",
        );
    }

    public function history(): View
    {
        $orders = Order::query()
            ->with(['table', 'items'])
            ->where('payment_status', PaymentStatus::Paid)
            ->where('kitchen_status', KitchenStatus::Completed)
            ->orderByDesc('completed_at')
            ->paginate(20);

        return view('kitchen.history', [
            'orders' => $orders,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildQueueData(): array
    {
        $orders = Order::query()
            ->activeKitchenQueue()
            ->with(['table', 'items'])
            ->get();

        return [
            'orders' => $orders,
            'counts' => [
                'waiting_list' => $orders->where('kitchen_status', KitchenStatus::WaitingList)->count(),
                'processing' => $orders->where('kitchen_status', KitchenStatus::Processing)->count(),
                'ready' => $orders->where('kitchen_status', KitchenStatus::Ready)->count(),
                'total' => $orders->count(),
            ],
        ];
    }
}
