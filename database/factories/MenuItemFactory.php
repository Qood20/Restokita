<?php

namespace Database\Factories;

use App\Enums\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.Str::random(4),
            'category' => fake()->randomElement(MenuCategory::cases()),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(8, 45) * 1000,
            'image_url' => null,
            'is_available' => true,
            'sort_order' => 0,
        ];
    }
}
