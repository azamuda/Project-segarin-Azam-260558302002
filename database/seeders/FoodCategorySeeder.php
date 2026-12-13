<?php

namespace Database\Seeders;

use App\Services\CatalogService;
use Illuminate\Database\Seeder;

class FoodCategorySeeder extends Seeder
{
    /**
     * Seed katalog kategori bahan makanan bawaan secara idempoten.
     */
    public function run(): void
    {
        app(CatalogService::class)->ensureDefaultCategoriesSeeded();
    }
}
