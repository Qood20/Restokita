<?php

namespace App\Models;

use App\Enums\KitchenStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'order_code',
    'public_token',
    'restaurant_table_id',
    'customer_note',
    'payment_method',
    'payment_status',
    'kitchen_status',
    'total_amount',
    'ingredient_cost_total',
    'ordered_at',
    'paid_at',
    'confirmed_at',
    'confirmed_by',
    'cooking_started_at',
    'ready_at',
    'completed_at',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'kitchen_status' => KitchenStatus::class,
            'total_amount' => 'integer',
            'ingredient_cost_total' => 'integer',
            'ordered_at' => 'datetime',
            'paid_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cooking_started_at' => 'datetime',
            'ready_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'public_token';
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    #[Scope]
    protected function paid(Builder $query): Builder
    {
        return $query->where('payment_status', PaymentStatus::Paid);
    }

    #[Scope]
    protected function pendingCashConfirmation(Builder $query): Builder
    {
        return $query
            ->where('payment_method', PaymentMethod::Cash)
            ->where('payment_status', PaymentStatus::Pending);
    }

    #[Scope]
    protected function activeKitchenQueue(Builder $query): Builder
    {
        return $query
            ->where('payment_status', PaymentStatus::Paid)
            ->whereNotNull('paid_at')
            ->whereIn('kitchen_status', [
                KitchenStatus::WaitingList,
                KitchenStatus::Processing,
                KitchenStatus::Ready,
            ])
            ->orderBy('paid_at')
            ->orderBy('id');
    }

    public static function generatePublicToken(): string
    {
        do {
            $token = Str::random(40);
        } while (self::where('public_token', $token)->exists());

        return $token;
    }

    public static function generateOrderCode(): string
    {
        $prefix = 'RK-'.now()->format('ymd').'-';
        $latest = self::where('order_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('order_code');

        $nextNumber = 1;
        if ($latest !== null) {
            $parts = explode('-', $latest);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function formattedTotal(): string
    {
        return 'Rp'.number_format($this->total_amount, 0, ',', '.');
    }

    public function formattedIngredientCost(): string
    {
        return $this->ingredient_cost_total === null
            ? 'Belum dihitung'
            : 'Rp'.number_format($this->ingredient_cost_total, 0, ',', '.');
    }

    public function itemsSummary(): string
    {
        return $this->items
            ->map(fn (OrderItem $item): string => $item->quantity > 1 ? "{$item->item_name} ({$item->quantity}x)" : $item->item_name)
            ->implode(' + ');
    }

    public function queuePosition(): ?int
    {
        if ($this->payment_status !== PaymentStatus::Paid || $this->paid_at === null) {
            return null;
        }

        if (! in_array($this->kitchen_status, [KitchenStatus::WaitingList, KitchenStatus::Processing, KitchenStatus::Ready], true)) {
            return null;
        }

        return self::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->whereIn('kitchen_status', [
                KitchenStatus::WaitingList,
                KitchenStatus::Processing,
                KitchenStatus::Ready,
            ])
            ->where(function (Builder $query): void {
                $query->where('paid_at', '<', $this->paid_at)
                    ->orWhere(function (Builder $sub): void {
                        $sub->where('paid_at', '=', $this->paid_at)
                            ->where('id', '<=', $this->id);
                    });
            })
            ->count();
    }
}
