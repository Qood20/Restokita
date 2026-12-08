<?php

namespace Database\Factories;

use App\Models\RestaurantTable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<RestaurantTable>
 */
class RestaurantTableFactory extends Factory
{
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 50);

        return [
            'table_number' => $number,
            'name' => 'Meja '.$number,
            'capacity' => 4,
            'qr_token' => Str::random(32),
            'is_active' => true,
        ];
    }
}
