<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CuratedRecipe;
use App\Models\FoodCategory;
use App\Models\StorageTip;
use App\Services\CatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminCatalogController extends Controller
{
    /**
     * Simpan kategori bahan makanan baru ke katalog platform.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $payload = $this->validateCategoryPayload($request);
        $category = FoodCategory::create($payload);

        Log::info('Admin created food category', [
            'admin_id' => $request->user()?->id,
            'category_id' => $category->id,
            'name' => $category->name,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    /**
     * Perbarui kategori bahan makanan yang sudah ada.
     */
    public function updateCategory(Request $request, FoodCategory $foodCategory): RedirectResponse
    {
        $payload = $this->validateCategoryPayload($request, $foodCategory->id);
        $foodCategory->update($payload);

        Log::info('Admin updated food category', [
            'admin_id' => $request->user()?->id,
            'category_id' => $foodCategory->id,
            'name' => $foodCategory->name,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Kategori \"{$foodCategory->name}\" berhasil diperbarui.");
    }

    /**
     * Hapus kategori bahan makanan dari katalog aktif (soft delete).
     */
    public function destroyCategory(Request $request, FoodCategory $foodCategory): RedirectResponse
    {
        $categoryId = $foodCategory->id;
        $name = $foodCategory->name;
        $foodCategory->delete();

        Log::info('Admin deleted food category', [
            'admin_id' => $request->user()?->id,
            'category_id' => $categoryId,
            'name' => $name,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Kategori \"{$name}\" berhasil dihapus.");
    }

    /**
     * Simpan resep kurasi baru ke katalog platform.
     */
    public function storeRecipe(Request $request, CatalogService $catalog): RedirectResponse
    {
        $payload = $this->validateRecipePayload($request, $catalog);
        $recipe = CuratedRecipe::create($payload);

        Log::info('Admin created curated recipe', [
            'admin_id' => $request->user()?->id,
            'recipe_id' => $recipe->id,
            'title' => $recipe->title,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Resep \"{$recipe->title}\" berhasil ditambahkan ke katalog.");
    }

    /**
     * Perbarui resep kurasi yang sudah ada.
     */
    public function updateRecipe(Request $request, CuratedRecipe $curatedRecipe, CatalogService $catalog): RedirectResponse
    {
        $payload = $this->validateRecipePayload($request, $catalog);
        $curatedRecipe->update($payload);

        Log::info('Admin updated curated recipe', [
            'admin_id' => $request->user()?->id,
            'recipe_id' => $curatedRecipe->id,
            'title' => $curatedRecipe->title,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Resep \"{$curatedRecipe->title}\" berhasil diperbarui.");
    }

    /**
     * Hapus resep kurasi dari katalog aktif (soft delete).
     */
    public function destroyRecipe(Request $request, CuratedRecipe $curatedRecipe): RedirectResponse
    {
        $recipeId = $curatedRecipe->id;
        $title = $curatedRecipe->title;
        $curatedRecipe->delete();

        Log::info('Admin deleted curated recipe', [
            'admin_id' => $request->user()?->id,
            'recipe_id' => $recipeId,
            'title' => $title,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Resep \"{$title}\" berhasil dihapus dari katalog.");
    }

    /**
     * Simpan panduan tips penyimpanan baru ke katalog platform.
     */
    public function storeTip(Request $request): RedirectResponse
    {
        $payload = $this->validateTipPayload($request);
        $tip = StorageTip::create($payload);

        Log::info('Admin created storage tip', [
            'admin_id' => $request->user()?->id,
            'tip_id' => $tip->id,
            'title' => $tip->title,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Tips penyimpanan \"{$tip->title}\" berhasil ditambahkan.");
    }

    /**
     * Perbarui panduan tips penyimpanan yang sudah ada.
     */
    public function updateTip(Request $request, StorageTip $storageTip): RedirectResponse
    {
        $payload = $this->validateTipPayload($request);
        $storageTip->update($payload);

        Log::info('Admin updated storage tip', [
            'admin_id' => $request->user()?->id,
            'tip_id' => $storageTip->id,
            'title' => $storageTip->title,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Tips penyimpanan \"{$storageTip->title}\" berhasil diperbarui.");
    }

    /**
     * Hapus panduan tips penyimpanan dari katalog aktif (soft delete).
     */
    public function destroyTip(Request $request, StorageTip $storageTip): RedirectResponse
    {
        $tipId = $storageTip->id;
        $title = $storageTip->title;
        $storageTip->delete();

        Log::info('Admin deleted storage tip', [
            'admin_id' => $request->user()?->id,
            'tip_id' => $tipId,
            'title' => $title,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Tips penyimpanan \"{$title}\" berhasil dihapus.");
    }

    /**
     * Validasi dan normalisasi payload kategori bahan makanan dari form Admin.
     *
     * @return array<string, string>
     */
    private function validateCategoryPayload(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('food_categories', 'name')->ignore($ignoreId),
            ],
            'icon' => ['nullable', 'string', 'max:16'],
            'default_storage' => ['required', 'string', 'max:120'],
            'avg_shelf_life' => ['required', 'string', 'max:80'],
            'status' => ['nullable', 'string', Rule::in(['Aktif', 'Nonaktif'])],
        ]);

        $name = trim($validated['name']);
        $baseSlug = Str::slug($name) ?: 'kategori';
        $slug = $baseSlug;
        $counter = 2;

        while (FoodCategory::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $icon = trim((string) ($validated['icon'] ?? ''));

        return [
            'name' => $name,
            'slug' => $slug,
            'icon' => $icon !== '' ? $icon : '🥬',
            'default_storage' => trim($validated['default_storage']),
            'avg_shelf_life' => trim($validated['avg_shelf_life']),
            'status' => $validated['status'] ?? 'Aktif',
        ];
    }

    /**
     * Validasi dan normalisasi payload resep kurasi dari form Admin.
     *
     * @return array<string, mixed>
     */
    private function validateRecipePayload(Request $request, CatalogService $catalog): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'category_slug' => ['nullable', 'string', Rule::in(array_keys(CuratedRecipe::CATEGORY_SLUGS))],
            'prep_time' => ['required', 'string', 'max:50'],
            'difficulty' => ['required', 'string', Rule::in(CuratedRecipe::DIFFICULTIES)],
            'keyword' => ['nullable', 'string', 'max:80'],
            'ingredients' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string', 'max:600'],
            'steps' => ['required', 'string', 'max:3000'],
        ]);

        $ingredients = $catalog->parseIngredients($validated['ingredients']);
        if ($ingredients === []) {
            throw ValidationException::withMessages([
                'ingredients' => 'Masukkan minimal satu bahan utama (pisahkan dengan koma atau baris baru).',
            ]);
        }

        $steps = $catalog->parseSteps($validated['steps']);
        if ($steps === []) {
            throw ValidationException::withMessages([
                'steps' => 'Masukkan minimal satu langkah memasak.',
            ]);
        }

        $keyword = trim((string) ($validated['keyword'] ?? ''));
        $category = trim($validated['category']);
        $slug = trim((string) ($validated['category_slug'] ?? ''));
        $resolvedSlug = $slug !== '' ? $slug : CuratedRecipe::inferCategorySlug($category);

        return [
            'title' => trim($validated['title']),
            'category' => $category,
            'category_slug' => $resolvedSlug,
            'tags' => CuratedRecipe::inferTags($category, $ingredients, $resolvedSlug),
            'prep_time' => trim($validated['prep_time']),
            'difficulty' => $validated['difficulty'],
            'keyword' => $keyword !== '' ? $keyword : $ingredients[0],
            'matched_ingredients' => $ingredients,
            'description' => trim($validated['description']),
            'steps' => $steps,
        ];
    }

    /**
     * Validasi dan normalisasi payload tips penyimpanan dari form Admin.
     *
     * @return array<string, string>
     */
    private function validateTipPayload(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', Rule::in(array_keys(StorageTip::CATEGORY_LABELS))],
            'storage' => ['required', 'string', 'max:120'],
            'duration' => ['required', 'string', 'max:80'],
            'priority' => ['required', 'string', Rule::in(StorageTip::PRIORITIES)],
            'temp' => ['required', 'string', 'max:60'],
            'do_guidance' => ['required', 'string', 'max:1000'],
            'dont_guidance' => ['required', 'string', 'max:1000'],
        ]);

        $category = $validated['category'];

        return [
            'category' => $category,
            'category_label' => StorageTip::CATEGORY_LABELS[$category],
            'icon' => StorageTip::CATEGORY_ICONS[$category] ?? '🥬',
            'title' => trim($validated['title']),
            'storage' => trim($validated['storage']),
            'duration' => trim($validated['duration']),
            'priority' => $validated['priority'],
            'temp' => trim($validated['temp']),
            'do_guidance' => trim($validated['do_guidance']),
            'dont_guidance' => trim($validated['dont_guidance']),
        ];
    }
}
