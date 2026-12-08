<?php

namespace Database\Seeders;

use App\Services\CatalogService;
use Illuminate\Database\Seeder;

class StorageTipSeeder extends Seeder
{
    /**
     * Seed panduan tips penyimpanan bawaan secara idempoten.
     */
    public function run(): void
    {
        app(CatalogService::class)->ensureDefaultTipsSeeded();
    }
}
