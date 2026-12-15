<?php

namespace App\Services;

use App\Models\CuratedRecipe;
use App\Models\FoodCategory;
use App\Models\FoodItem;
use App\Models\StorageTip;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class CatalogService
{
    public const CACHE_KEY_CATEGORIES = 'segarin.catalog.categories';

    public const CACHE_KEY_RECIPES = 'segarin.catalog.recipes';

    public const CACHE_KEY_STORAGE_TIPS = 'segarin.catalog.storage_tips';

    private const CACHE_TTL_SECONDS = 600;

    /** @var array<int, array<string, mixed>>|null */
    private ?array $categoriesMemo = null;

    /** @var array<int, array<string, mixed>>|null */
    private ?array $recipesMemo = null;

    /** @var array<int, array<string, mixed>>|null */
    private ?array $tipsMemo = null;

    /**
     * Bersihkan seluruh cache katalog dari instance ini maupun file cache lintas request.
     */
    public function clearCache(): void
    {
        $this->categoriesMemo = null;
        $this->recipesMemo = null;
        $this->tipsMemo = null;

        try {
            $store = Cache::store('file');
            $store->forget(self::CACHE_KEY_CATEGORIES);
            $store->forget(self::CACHE_KEY_RECIPES);
            $store->forget(self::CACHE_KEY_STORAGE_TIPS);
        } catch (Throwable) {
            // Abaikan bila file cache sementara tidak dapat diakses.
        }
    }

    /**
     * Bersihkan cache katalog secara statis (dipanggil dari model event).
     */
    public static function flushCache(): void
    {
        app(self::class)->clearCache();
    }

    /**
     * Pastikan katalog kategori bahan makanan bawaan terisi ke database secara idempoten.
     */
    public function ensureDefaultCategoriesSeeded(): void
    {
        if (! Schema::hasTable('food_categories') || FoodCategory::withTrashed()->exists()) {
            return;
        }

        $now = now();
        $rows = [];

        foreach (config('segarin.categories', []) as $category) {
            $name = (string) ($category['name'] ?? 'Lainnya');

            $rows[] = [
                'name' => $name,
                'slug' => (string) ($category['slug'] ?? Str::slug($name)),
                'icon' => (string) ($category['icon'] ?? '🥬'),
                'default_storage' => (string) ($category['default_storage'] ?? 'Kulkas'),
                'avg_shelf_life' => (string) ($category['avg_shelf_life'] ?? '7 Hari'),
                'status' => (string) ($category['status'] ?? 'Aktif'),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            FoodCategory::insert($rows);
        }
    }

    /**
     * Pastikan katalog resep bawaan terisi ke database secara idempoten (tidak mengisi ulang jika semua pernah dihapus).
     */
    public function ensureDefaultRecipesSeeded(): void
    {
        if (! Schema::hasTable('curated_recipes') || CuratedRecipe::withTrashed()->exists()) {
            return;
        }

        $now = now();
        $rows = [];

        foreach (config('segarin.recipes', []) as $recipe) {
            $ingredients = array_values(array_map('strval', (array) ($recipe['matched_ingredients'] ?? [])));
            $category = (string) ($recipe['category'] ?? 'Lainnya');
            $slug = (string) ($recipe['category_slug'] ?? CuratedRecipe::inferCategorySlug($category));
            $tags = is_array($recipe['tags'] ?? null) && $recipe['tags'] !== []
                ? array_values(array_map('strval', $recipe['tags']))
                : CuratedRecipe::inferTags($category, $ingredients, $slug);

            $rows[] = [
                'title' => (string) ($recipe['title'] ?? 'Resep SegarIn'),
                'category' => $category,
                'category_slug' => $slug,
                'tags' => json_encode($tags, JSON_UNESCAPED_UNICODE),
                'prep_time' => (string) ($recipe['prep_time'] ?? '15 Menit'),
                'difficulty' => (string) ($recipe['difficulty'] ?? 'Mudah'),
                'keyword' => (string) ($recipe['keyword'] ?? ($ingredients[0] ?? 'Bahan Dapur')),
                'matched_ingredients' => json_encode($ingredients, JSON_UNESCAPED_UNICODE),
                'description' => (string) ($recipe['description'] ?? ''),
                'steps' => json_encode(array_values(array_map('strval', (array) ($recipe['steps'] ?? []))), JSON_UNESCAPED_UNICODE),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            CuratedRecipe::insert($rows);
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

        $now = now();
        $rows = [];

        foreach (config('segarin.storage_tips', []) as $tip) {
            $category = (string) ($tip['category'] ?? 'sayuran');

            $rows[] = [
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
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            StorageTip::insert($rows);
        }
    }

    /**
     * Ambil seluruh kategori bahan makanan aktif dari database (atau fallback config jika tabel belum ada).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getCategories(): array
    {
        if (! app()->runningUnitTests() && $this->categoriesMemo !== null) {
            return $this->categoriesMemo;
        }

        $resolver = function (): array {
            if (! Schema::hasTable('food_categories')) {
                return config('segarin.categories', []);
            }

            $this->ensureDefaultCategoriesSeeded();

            return FoodCategory::query()
                ->orderBy('id')
                ->get()
                ->map(fn (FoodCategory $category): array => $category->toCatalogArray())
                ->all();
        };

        $result = $this->rememberCatalog(self::CACHE_KEY_CATEGORIES, $resolver);

        return app()->runningUnitTests() ? $result : ($this->categoriesMemo = $result);
    }

    /**
     * Ambil daftar nama kategori aktif untuk dropdown dan validasi User & Admin.
     *
     * @return array<int, string>
     */
    public function getCategoryNames(): array
    {
        $names = collect($this->getCategories())
            ->where('status', 'Aktif')
            ->pluck('name')
            ->filter(fn (mixed $name): bool => is_string($name) && trim($name) !== '')
            ->values()
            ->all();

        return $names !== [] ? $names : FoodItem::CATEGORIES;
    }

    /**
     * Ambil seluruh resep kurasi aktif dari database (atau fallback config jika tabel belum dimigrasi).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecipes(): array
    {
        if (! app()->runningUnitTests() && $this->recipesMemo !== null) {
            return $this->recipesMemo;
        }

        $resolver = function (): array {
            if (! Schema::hasTable('curated_recipes')) {
                return config('segarin.recipes', []);
            }

            $this->ensureDefaultRecipesSeeded();

            return CuratedRecipe::query()
                ->orderBy('id')
                ->get()
                ->map(fn (CuratedRecipe $recipe): array => $recipe->toCatalogArray())
                ->all();
        };

        $result = $this->rememberCatalog(self::CACHE_KEY_RECIPES, $resolver);

        return app()->runningUnitTests() ? $result : ($this->recipesMemo = $result);
    }

    /**
     * Ambil seluruh tips penyimpanan aktif dari database (atau fallback config jika tabel belum dimigrasi).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getStorageTips(): array
    {
        if (! app()->runningUnitTests() && $this->tipsMemo !== null) {
            return $this->tipsMemo;
        }

        $resolver = function (): array {
            if (! Schema::hasTable('storage_tips')) {
                return config('segarin.storage_tips', []);
            }

            $this->ensureDefaultTipsSeeded();

            return StorageTip::query()
                ->orderBy('id')
                ->get()
                ->map(fn (StorageTip $tip): array => $tip->toCatalogArray())
                ->all();
        };

        $result = $this->rememberCatalog(self::CACHE_KEY_STORAGE_TIPS, $resolver);

        return app()->runningUnitTests() ? $result : ($this->tipsMemo = $result);
    }

    /**
     * Simpan hasil pembacaan katalog di file cache (kecuali saat pengujian unit/fitur).
     *
     * @template T
     *
     * @param  callable(): T  $resolver
     * @return T
     */
    private function rememberCatalog(string $key, callable $resolver): mixed
    {
        if (app()->runningUnitTests()) {
            $this->categoriesMemo = null;
            $this->recipesMemo = null;
            $this->tipsMemo = null;

            return $resolver();
        }

        try {
            return Cache::store('file')->remember($key, self::CACHE_TTL_SECONDS, $resolver);
        } catch (Throwable) {
            return $resolver();
        }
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
