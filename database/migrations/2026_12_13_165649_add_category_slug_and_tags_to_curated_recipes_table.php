<?php

use App\Models\CuratedRecipe;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('curated_recipes', function (Blueprint $table): void {
            $table->string('category_slug', 40)->nullable()->index()->after('category');
            $table->json('tags')->nullable()->after('category_slug');
        });

        DB::table('curated_recipes')
            ->select(['id', 'category', 'matched_ingredients'])
            ->orderBy('id')
            ->chunkById(100, function ($rows): void {
                foreach ($rows as $row) {
                    $ingredients = json_decode((string) ($row->matched_ingredients ?? '[]'), true);
                    $slug = CuratedRecipe::inferCategorySlug((string) $row->category);
                    $tags = CuratedRecipe::inferTags((string) $row->category, is_array($ingredients) ? $ingredients : []);

                    DB::table('curated_recipes')
                        ->where('id', $row->id)
                        ->update([
                            'category_slug' => $slug,
                            'tags' => json_encode($tags),
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('curated_recipes', function (Blueprint $table): void {
            $table->dropIndex(['category_slug']);
            $table->dropColumn(['category_slug', 'tags']);
        });
    }
};
