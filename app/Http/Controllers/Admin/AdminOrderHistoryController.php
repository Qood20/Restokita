<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class AdminOrderHistoryController extends Controller
{
    public function __invoke(): View
    {
        $paidOrders = Order::query()->paid();

        $orders = (clone $paidOrders)
            ->with(['table', 'items'])
            ->orderByDesc('paid_at')
            ->paginate(20);

        $todayTotal = (int) (clone $paidOrders)
            ->whereDate('paid_at', today())
            ->sum('total_amount');

        $todayCount = (clone $paidOrders)
            ->whereDate('paid_at', today())
            ->count();

        return view('admin.orders.history', [
            'orders' => $orders,
            'todayTotal' => $todayTotal,
            'todayCount' => $todayCount,
        ]);
    }
}
