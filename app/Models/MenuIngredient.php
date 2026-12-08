<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['menu_item_id', 'name', 'amount', 'unit', 'cost_per_portion'])]
class MenuIngredient extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:3',
            'cost_per_portion' => 'integer',
        ];
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }
}
