<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'menu_item_id',
    'item_name',
    'unit_price',
    'quantity',
    'subtotal',
    'ingredient_cost_total',
    'ingredients_snapshot',
    'notes',
])]
class OrderItem extends Model
{
    protected function casts(): array
    {
        return [
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'subtotal' => 'integer',
            'ingredient_cost_total' => 'integer',
            'ingredients_snapshot' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function formattedSubtotal(): string
    {
        return 'Rp'.number_format($this->subtotal, 0, ',', '.');
    }

    public function formattedIngredientCost(): string
    {
        return $this->ingredient_cost_total === null
            ? 'Belum dihitung'
            : 'Rp'.number_format($this->ingredient_cost_total, 0, ',', '.');
    }
}
