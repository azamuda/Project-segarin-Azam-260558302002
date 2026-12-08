<?php

namespace Database\Factories;

use App\Models\StorageTip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StorageTip>
 */
class StorageTipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => 'sayuran',
            'category_label' => 'Sayuran',
            'title' => fake()->sentence(4),
            'storage' => 'Crisper Box',
            'icon' => '🥬',
            'duration' => '5 - 7 Hari',
            'priority' => 'Standar',
            'do_guidance' => 'Simpan dalam wadah kering tertutup rapat.',
            'dont_guidance' => 'Jangan mencuci sebelum disimpan.',
            'temp' => '2°C - 5°C',
        ];
    }
}
