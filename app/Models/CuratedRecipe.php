<?php

namespace App\Models;

use Database\Factories\CuratedRecipeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'title',
    'category',
    'prep_time',
    'difficulty',
    'keyword',
    'matched_ingredients',
    'description',
    'steps',
])]
class CuratedRecipe extends Model
{
    /** @use HasFactory<CuratedRecipeFactory> */
    use HasFactory, SoftDeletes;

    public const DIFFICULTIES = [
        'Sangat Mudah',
        'Mudah',
        'Sedang',
        'Menengah',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'matched_ingredients' => 'array',
            'steps' => 'array',
        ];
    }

    /**
     * Konversi record database menjadi array terstruktur yang dipakai oleh halaman User & Admin.
     *
     * @return array{
     *     id: int,
     *     title: string,
     *     category: string,
     *     prep_time: string,
     *     difficulty: string,
     *     keyword: string,
     *     matched_ingredients: array<int, string>,
     *     description: string,
     *     steps: array<int, string>
     * }
     */
    public function toCatalogArray(): array
    {
        $ingredients = array_values(array_map('strval', (array) ($this->matched_ingredients ?? [])));

        return [
            'id' => (int) $this->id,
            'title' => (string) $this->title,
            'category' => (string) $this->category,
            'prep_time' => (string) $this->prep_time,
            'difficulty' => (string) $this->difficulty,
            'keyword' => (string) ($this->keyword ?: ($ingredients[0] ?? 'Bahan Dapur')),
            'matched_ingredients' => $ingredients,
            'description' => (string) $this->description,
            'steps' => array_values(array_map('strval', (array) ($this->steps ?? []))),
        ];
    }
}
