<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminTableRequest;
use App\Models\RestaurantTable;
use App\Services\QrCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminTableController extends Controller
{
    public function index(QrCodeGenerator $qrGenerator): View
    {
        $tables = RestaurantTable::query()
            ->orderBy('table_number')
            ->get()
            ->map(fn (RestaurantTable $table): array => [
                'table' => $table,
                'url' => $table->orderUrl(),
                'qr_svg' => $qrGenerator->toSvg($table->orderUrl(), 170, '#2D211B', '#FFFFFF'),
            ]);

        return view('admin.tables.index', [
            'tables' => $tables,
        ]);
    }

    public function store(StoreAdminTableRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        RestaurantTable::query()->create([
            'table_number' => $validated['table_number'],
            'name' => 'Meja '.$validated['table_number'],
            'capacity' => $validated['capacity'],
            'qr_token' => RestaurantTable::generateUniqueToken(),
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.tables.index')
            ->with('success', "Meja {$validated['table_number']} berhasil ditambahkan dan QR dibuat otomatis.");
    }
}
