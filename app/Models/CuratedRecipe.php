<?php

namespace App\Models;

use App\Services\CatalogService;
use Database\Factories\CuratedRecipeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'title',
    'category',
    'category_slug',
    'tags',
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

    protected static function booted(): void
    {
        static::saved(fn () => CatalogService::flushCache());
        static::deleted(fn () => CatalogService::flushCache());
        static::restored(fn () => CatalogService::flushCache());
    }

    public const CATEGORY_SLUGS = [
        'sayuran' => 'Sayuran',
        'daging' => 'Daging',
        'ikan' => 'Ikan & Seafood',
        'telur' => 'Telur',
        'buah' => 'Buah-buahan',
        'protein' => 'Protein',
        'sarapan' => 'Sarapan & Roti',
    ];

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
            'tags' => 'array',
            'matched_ingredients' => 'array',
            'steps' => 'array',
        ];
    }

    /**
     * Tentukan slug kategori terstandar dari label kategori resep.
     */
    public static function inferCategorySlug(string $category): string
    {
        $cat = strtolower(trim($category));

        return match (true) {
            str_contains($cat, 'sarapan') || str_contains($cat, 'roti') => 'sarapan',
            str_contains($cat, 'ikan') || str_contains($cat, 'seafood') => 'ikan',
            str_contains($cat, 'daging') || str_contains($cat, 'ayam') => 'daging',
            str_contains($cat, 'telur') => 'telur',
            str_contains($cat, 'protein') || str_contains($cat, 'tahu') || str_contains($cat, 'tempe') => 'protein',
            str_contains($cat, 'buah') => 'buah',
            default => 'sayuran',
        };
    }

    /**
     * Bangun daftar tag terstandar untuk memastikan konsistensi filter resep (termasuk filter protein & campuran).
     *
     * @param  array<int, string>  $ingredients
     * @return array<int, string>
     */
    public static function inferTags(string $category, array $ingredients = [], ?string $explicitSlug = null): array
    {
        $cat = strtolower(trim($category));
        $ingText = strtolower(implode(' ', $ingredients));
        $tags = [];

        if ($explicitSlug !== null && array_key_exists($explicitSlug, self::CATEGORY_SLUGS)) {
            $tags[] = $explicitSlug;
        }

        $tags[] = self::inferCategorySlug($category);

        if (str_contains($cat, 'sayur')) {
            $tags[] = 'sayuran';
        }
        if (str_contains($cat, 'buah')) {
            $tags[] = 'buah';
        }
        if (str_contains($cat, 'sarapan') || str_contains($cat, 'roti')) {
            $tags[] = 'sarapan';
        }
        if (str_contains($cat, 'daging') || str_contains($cat, 'ayam')) {
            $tags[] = 'daging';
            $tags[] = 'protein';
        }
        if (str_contains($cat, 'ikan') || str_contains($cat, 'seafood')) {
            $tags[] = 'ikan';
            $tags[] = 'protein';
        }
        if (str_contains($cat, 'telur')) {
            $tags[] = 'telur';
            $tags[] = 'protein';
        }
        if (str_contains($cat, 'protein') || str_contains($cat, 'tahu') || str_contains($cat, 'tempe')
            || str_contains($ingText, 'tahu') || str_contains($ingText, 'tempe')
            || str_contains($ingText, 'ayam') || str_contains($ingText, 'daging')
            || str_contains($ingText, 'ikan') || str_contains($ingText, 'telur')) {
            $tags[] = 'protein';
        }

        return array_values(array_unique($tags));
    }

    /**
     * Konversi record database menjadi array terstruktur yang dipakai oleh halaman User & Admin.
     *
     * @return array{
     *     id: int,
     *     title: string,
     *     category: string,
     *     category_slug: string,
     *     tags: array<int, string>,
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
        $slug = $this->category_slug ?: self::inferCategorySlug((string) $this->category);
        $rawTags = is_array($this->tags) && $this->tags !== []
            ? array_values(array_map('strval', $this->tags))
            : self::inferTags((string) $this->category, $ingredients, $slug);

        return [
            'id' => (int) $this->id,
            'title' => (string) $this->title,
            'category' => (string) $this->category,
            'category_slug' => (string) $slug,
            'tags' => $rawTags,
            'prep_time' => (string) $this->prep_time,
            'difficulty' => (string) $this->difficulty,
            'keyword' => (string) ($this->keyword ?: ($ingredients[0] ?? 'Bahan Dapur')),
            'matched_ingredients' => $ingredients,
            'description' => (string) $this->description,
            'steps' => array_values(array_map('strval', (array) ($this->steps ?? []))),
        ];
    }
}
