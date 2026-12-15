<?php

namespace App\Models;

use App\Services\CatalogService;
use Database\Factories\FoodCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'slug',
    'icon',
    'default_storage',
    'avg_shelf_life',
    'status',
])]
class FoodCategory extends Model
{
    /** @use HasFactory<FoodCategoryFactory> */
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        static::saved(fn () => CatalogService::flushCache());
        static::deleted(fn () => CatalogService::flushCache());
        static::restored(fn () => CatalogService::flushCache());
    }

    /**
     * Konversi record database menjadi struktur array standar katalog kategori.
     *
     * @return array{
     *     id: int,
     *     name: string,
     *     slug: string,
     *     icon: string,
     *     default_storage: string,
     *     avg_shelf_life: string,
     *     status: string
     * }
     */
    public function toCatalogArray(): array
    {
        return [
            'id' => (int) $this->id,
            'name' => (string) $this->name,
            'slug' => (string) $this->slug,
            'icon' => (string) ($this->icon ?: '🥬'),
            'default_storage' => (string) $this->default_storage,
            'avg_shelf_life' => (string) $this->avg_shelf_life,
            'status' => (string) ($this->status ?: 'Aktif'),
        ];
    }
}
