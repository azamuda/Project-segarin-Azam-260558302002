<?php

namespace Database\Factories;

use App\Models\FoodCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FoodCategory>
 */
class FoodCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->word()).' Segar';

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'icon' => '🥬',
            'default_storage' => 'Kulkas',
            'avg_shelf_life' => '5 - 7 Hari',
            'status' => 'Aktif',
        ];
    }
}
