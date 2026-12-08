<?php

namespace Database\Seeders;

use App\Services\CatalogService;
use Illuminate\Database\Seeder;

class CuratedRecipeSeeder extends Seeder
{
    /**
     * Seed katalog resep kurasi bawaan secara idempoten.
     */
    public function run(): void
    {
        app(CatalogService::class)->ensureDefaultRecipesSeeded();
    }
}
