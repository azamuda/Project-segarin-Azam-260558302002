<?php

namespace App\Models;

use App\Services\CatalogService;
use Database\Factories\StorageTipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'category',
    'category_label',
    'title',
    'storage',
    'icon',
    'duration',
    'priority',
    'do_guidance',
    'dont_guidance',
    'temp',
])]
class StorageTip extends Model
{
    /** @use HasFactory<StorageTipFactory> */
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        static::saved(fn () => CatalogService::flushCache());
        static::deleted(fn () => CatalogService::flushCache());
        static::restored(fn () => CatalogService::flushCache());
    }

    public const CATEGORY_LABELS = [
        'sayuran' => 'Sayuran',
        'buah' => 'Buah-buahan',
        'daging' => 'Daging',
        'ikan' => 'Ikan & Seafood',
        'minuman' => 'Minuman & Susu',
        'pantry' => 'Bumbu & Pantry',
    ];

    public const CATEGORY_ICONS = [
        'sayuran' => '🥬',
        'buah' => '🍎',
        'daging' => '🥩',
        'ikan' => '🐟',
        'minuman' => '🥛',
        'pantry' => '🧄',
    ];

    public const PRIORITIES = [
        'Standar',
        'Penting',
        'Tinggi',
        'Sangat Penting',
    ];

    /**
     * Konversi record database menjadi array terstruktur yang dipakai oleh halaman User & Admin.
     *
     * @return array{
     *     id: int,
     *     category: string,
     *     category_label: string,
     *     title: string,
     *     storage: string,
     *     icon: string,
     *     duration: string,
     *     priority: string,
     *     do: string,
     *     dont: string,
     *     temp: string
     * }
     */
    public function toCatalogArray(): array
    {
        return [
            'id' => (int) $this->id,
            'category' => (string) $this->category,
            'category_label' => (string) $this->category_label,
            'title' => (string) $this->title,
            'storage' => (string) $this->storage,
            'icon' => (string) ($this->icon ?: (self::CATEGORY_ICONS[$this->category] ?? '🥬')),
            'duration' => (string) $this->duration,
            'priority' => (string) $this->priority,
            'do' => (string) $this->do_guidance,
            'dont' => (string) $this->dont_guidance,
            'temp' => (string) $this->temp,
        ];
    }
}
