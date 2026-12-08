<?php

namespace Database\Factories;

use App\Models\CuratedRecipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CuratedRecipe>
 */
class CuratedRecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'category' => 'Sayuran',
            'prep_time' => '15 Menit',
            'difficulty' => 'Mudah',
            'keyword' => 'Bayam',
            'matched_ingredients' => ['Bayam', 'Bawang Putih'],
            'description' => fake()->sentence(10),
            'steps' => [
                'Siapkan dan cuci bahan hingga bersih.',
                'Tumis bumbu hingga harum, lalu masukkan bahan utama.',
            ],
        ];
    }
}
