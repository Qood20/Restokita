<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.index', [
            'tableCount' => RestaurantTable::query()->count(),
            'menuCount' => MenuItem::query()->count(),
            'incompleteRecipeCount' => MenuItem::query()->whereDoesntHave('ingredients')->count(),
            'orderCount' => Order::query()->count(),
        ]);
    }
}
