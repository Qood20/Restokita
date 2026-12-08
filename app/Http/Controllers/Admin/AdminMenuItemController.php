<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveAdminMenuItemRequest;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminMenuItemController extends Controller
{
    public function index(): View
    {
        return view('admin.menu-items.index', [
            'menuItems' => MenuItem::query()
                ->with('ingredients')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.menu-items.form', [
            'menuItem' => new MenuItem,
            'isEditing' => false,
        ]);
    }

    public function store(SaveAdminMenuItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $ingredients = $validated['ingredients'];
        unset($validated['ingredients']);

        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['sort_order'] = (int) MenuItem::query()->max('sort_order') + 1;
        $validated['is_available'] = true;

        DB::transaction(function () use ($validated, $ingredients): void {
            $menuItem = MenuItem::query()->create($validated);
            $menuItem->ingredients()->createMany($ingredients);
        });

        return redirect()
            ->route('admin.menu-items.index')
            ->with('success', 'Menu berhasil ditambahkan beserta resep bahan.');
    }

    public function edit(MenuItem $menuItem): View
    {
        $menuItem->load('ingredients');

        return view('admin.menu-items.form', [
            'menuItem' => $menuItem,
            'isEditing' => true,
        ]);
    }

    public function update(SaveAdminMenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validated();
        $ingredients = $validated['ingredients'];
        unset($validated['ingredients']);

        $validated['slug'] = $this->uniqueSlug($validated['name'], $menuItem);

        DB::transaction(function () use ($menuItem, $validated, $ingredients): void {
            $menuItem->update($validated);
            $menuItem->ingredients()->delete();
            $menuItem->ingredients()->createMany($ingredients);
        });

        return redirect()
            ->route('admin.menu-items.index')
            ->with('success', "{$menuItem->name} berhasil diperbarui.");
    }

    public function toggleAvailability(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update(['is_available' => ! $menuItem->is_available]);
        $availability = $menuItem->is_available ? 'tersedia' : 'tidak tersedia';

        return back()->with('success', "{$menuItem->name} sekarang {$availability}.");
    }

    private function uniqueSlug(string $name, ?MenuItem $menuItem = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $suffix = 1;

        while (true) {
            $query = MenuItem::query()->where('slug', $slug);
            if ($menuItem !== null) {
                $query->where('id', '!=', $menuItem->id);
            }

            if (! $query->exists()) {
                return $slug;
            }

            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }
    }
}
