<?php

namespace App\Models;

use App\Enums\MenuCategory;
use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'category', 'description', 'price', 'image_url', 'is_available', 'sort_order'])]
class MenuItem extends Model
{
    /** @use HasFactory<MenuItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'category' => MenuCategory::class,
            'price' => 'integer',
            'is_available' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(MenuIngredient::class);
    }

    public function recipeCostPerPortion(): ?int
    {
        $ingredients = $this->ingredients;

        return $ingredients->isEmpty()
            ? null
            : (int) $ingredients->sum('cost_per_portion');
    }

    public function formattedRecipeCostPerPortion(): string
    {
        $cost = $this->recipeCostPerPortion();

        return $cost === null ? 'Resep belum dilengkapi' : 'Rp'.number_format($cost, 0, ',', '.');
    }

    #[Scope]
    protected function available(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    public function formattedPrice(): string
    {
        return 'Rp'.number_format($this->price, 0, ',', '.');
    }
}
