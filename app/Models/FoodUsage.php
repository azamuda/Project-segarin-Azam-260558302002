<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'food_item_id',
        'item_name',
        'category',
        'quantity',
        'unit',
        'type',
        'reason',
        'estimated_cost',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'used_at' => 'datetime',
            'estimated_cost' => 'decimal:2',
        ];
    }

    /**
     * Normalisasi dan format kolom kuantitas numerik agar ringkas di laporan dan riwayat.
     */
    protected function quantity(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value): ?string => $value === null
                ? null
                : FoodItem::formatNumericQuantity((float) $value),
            set: fn (mixed $value): float => FoodItem::normalizeNumericQuantity($value),
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function foodItem(): BelongsTo
    {
        return $this->belongsTo(FoodItem::class);
    }
}
