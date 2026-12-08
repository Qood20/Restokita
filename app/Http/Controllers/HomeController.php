<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use App\Services\QrCodeGenerator;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(QrCodeGenerator $qrGenerator): View
    {
        $tables = RestaurantTable::query()
            ->active()
            ->orderBy('table_number')
            ->get()
            ->map(function (RestaurantTable $table) use ($qrGenerator): array {
                return [
                    'table' => $table,
                    'url' => $table->orderUrl(),
                    'qr_svg' => $qrGenerator->toSvg($table->orderUrl(), 150, '#3B2820', '#FFFFFF'),
                ];
            });

        return view('home', [
            'tables' => $tables,
        ]);
    }
}
