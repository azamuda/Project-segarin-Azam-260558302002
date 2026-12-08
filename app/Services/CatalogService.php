<?php

namespace App\Services;

use App\Models\CuratedRecipe;
use App\Models\StorageTip;
use Illuminate\Support\Facades\Schema;

class CatalogService
{
    /**
     * Pastikan katalog resep bawaan terisi ke database secara idempoten (tidak mengisi ulang jika semua pernah dihapus).
     */
    public function ensureDefaultRecipesSeeded(): void
    {
        if (! Schema::hasTable('curated_recipes') || CuratedRecipe::withTrashed()->exists()) {
            return;
        }

        foreach (config('segarin.recipes', []) as $recipe) {
            $ingredients = array_values(array_map('strval', (array) ($recipe['matched_ingredients'] ?? [])));

            CuratedRecipe::create([
                'title' => (string) ($recipe['title'] ?? 'Resep SegarIn'),
                'category' => (string) ($recipe['category'] ?? 'Lainnya'),
                'prep_time' => (string) ($recipe['prep_time'] ?? '15 Menit'),
                'difficulty' => (string) ($recipe['difficulty'] ?? 'Mudah'),
                'keyword' => (string) ($recipe['keyword'] ?? ($ingredients[0] ?? 'Bahan Dapur')),
                'matched_ingredients' => $ingredients,
                'description' => (string) ($recipe['description'] ?? ''),
                'steps' => array_values(array_map('strval', (array) ($recipe['steps'] ?? []))),
            ]);
        }
    }

    /**
     * Pastikan katalog tips penyimpanan bawaan terisi ke database secara idempoten.
     */
    public function ensureDefaultTipsSeeded(): void
    {
        if (! Schema::hasTable('storage_tips') || StorageTip::withTrashed()->exists()) {
            return;
        }

        foreach (config('segarin.storage_tips', []) as $tip) {
            $category = (string) ($tip['category'] ?? 'sayuran');

            StorageTip::create([
                'category' => $category,
                'category_label' => (string) ($tip['category_label'] ?? (StorageTip::CATEGORY_LABELS[$category] ?? 'Sayuran')),
                'title' => (string) ($tip['title'] ?? 'Tips Penyimpanan'),
                'storage' => (string) ($tip['storage'] ?? 'Kulkas'),
                'icon' => (string) ($tip['icon'] ?? (StorageTip::CATEGORY_ICONS[$category] ?? '🥬')),
                'duration' => (string) ($tip['duration'] ?? '3 - 7 Hari'),
                'priority' => (string) ($tip['priority'] ?? 'Standar'),
                'do_guidance' => (string) ($tip['do'] ?? ''),
                'dont_guidance' => (string) ($tip['dont'] ?? ''),
                'temp' => (string) ($tip['temp'] ?? 'Suhu Ruang'),
            ]);
        }
    }

    /**
     * Ambil seluruh resep kurasi aktif dari database (atau fallback config jika tabel belum dimigrasi).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecipes(): array
    {
        if (! Schema::hasTable('curated_recipes')) {
            return config('segarin.recipes', []);
        }

        $this->ensureDefaultRecipesSeeded();

        return CuratedRecipe::query()
            ->orderBy('id')
            ->get()
            ->map(fn (CuratedRecipe $recipe): array => $recipe->toCatalogArray())
            ->all();
    }

    /**
     * Ambil seluruh tips penyimpanan aktif dari database (atau fallback config jika tabel belum dimigrasi).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getStorageTips(): array
    {
        if (! Schema::hasTable('storage_tips')) {
            return config('segarin.storage_tips', []);
        }

        $this->ensureDefaultTipsSeeded();

        return StorageTip::query()
            ->orderBy('id')
            ->get()
            ->map(fn (StorageTip $tip): array => $tip->toCatalogArray())
            ->all();
    }

    /**
     * Ubah input teks bahan (dipisah koma atau baris baru) menjadi daftar bersih unik.
     *
     * @return array<int, string>
     */
    public function parseIngredients(string $raw): array
    {
        $parts = preg_split('/[,\r\n]+/', $raw) ?: [];

        return collect($parts)
            ->map(fn (string $item): string => mb_substr(trim($item), 0, 80))
            ->filter(fn (string $item): bool => $item !== '')
            ->unique(fn (string $item): string => mb_strtolower($item))
            ->take(15)
            ->values()
            ->all();
    }

    /**
     * Ubah input langkah memasak per baris menjadi array langkah yang bersih.
     *
     * @return array<int, string>
     */
    public function parseSteps(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return collect($lines)
            ->map(fn (string $line): string => mb_substr(trim($line), 0, 300))
            ->filter(fn (string $line): bool => $line !== '')
            ->take(15)
            ->values()
            ->all();
    }
}
