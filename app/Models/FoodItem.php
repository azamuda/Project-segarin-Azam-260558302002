<?php

namespace App\Models;

use App\Services\FoodPhotoStorageService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FoodItem extends Model
{
    use HasFactory;

    public const EXPIRING_SOON_DAYS = 3;

    public const CATEGORIES = [
        'Sayuran',
        'Buah-buahan',
        'Daging',
        'Ikan',
        'Susu dan produk olahan',
        'Telur & Protein',
        'Minuman',
        'Bumbu dapur',
        'Makanan kemasan',
        'Lainnya',
    ];

    public const STORAGE_LOCATIONS = [
        'Kulkas',
        'Kulkas Bawah',
        'Crisper Box',
        'Pintu Kulkas',
        'Freezer',
        'Rak dapur',
        'Lemari penyimpanan',
        'Pantry Rak 2',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'photo_path',
        'category',
        'storage',
        'quantity',
        'unit',
        'purchase_price',
        'purchase_date',
        'expiry_date',
        'status',
        'consumed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'expiry_date' => 'date',
            'consumed_at' => 'datetime',
            'purchase_price' => 'decimal:2',
        ];
    }

    /**
     * Normalisasi dan format kolom kuantitas numerik agar ringkas di antarmuka.
     */
    protected function quantity(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value): ?string => $value === null
                ? null
                : self::formatNumericQuantity((float) $value),
            set: fn (mixed $value): float => self::normalizeNumericQuantity($value),
        );
    }

    /**
     * Konversi nilai input kuantitas menjadi angka positif dua desimal untuk disimpan di kolom decimal(10, 2).
     */
    public static function normalizeNumericQuantity(mixed $raw): float
    {
        if (is_int($raw) || is_float($raw)) {
            $val = round((float) $raw, 2);

            return $val > 0 ? min($val, 99999999.99) : 1.0;
        }

        $text = str_replace(',', '.', trim((string) ($raw ?? '')));
        if (preg_match('/^([0-9]+(?:\.[0-9]+)?)/', $text, $matches) === 1) {
            $val = round((float) $matches[1], 2);

            if ($val > 0) {
                return min($val, 99999999.99);
            }
        }

        return 1.0;
    }

    /**
     * Format angka desimal menjadi string ringkas tanpa nol berlebih di belakang koma.
     */
    public static function formatNumericQuantity(float $value): string
    {
        $rounded = round($value, 2);

        if (abs($rounded - round($rounded)) < 0.0001) {
            return (string) (int) round($rounded);
        }

        return rtrim(rtrim(number_format($rounded, 2, '.', ''), '0'), '.');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(FoodUsage::class);
    }

    /**
     * Batasi query pada bahan makanan yang masih aktif di dapur.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Batasi query pada bahan makanan yang sudah melewati tanggal kedaluwarsa.
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereDate('expiry_date', '<', now()->toDateString());
    }

    /**
     * Batasi query pada bahan makanan yang akan kedaluwarsa dalam rentang hari mendesak.
     */
    public function scopeExpiringSoon(Builder $query): Builder
    {
        $today = now()->toDateString();
        $threshold = now()->addDays(self::EXPIRING_SOON_DAYS)->toDateString();

        return $query->whereDate('expiry_date', '>=', $today)
            ->whereDate('expiry_date', '<=', $threshold);
    }

    /**
     * Batasi query pada bahan makanan yang masih aman lebih dari rentang hari mendesak.
     */
    public function scopeSafe(Builder $query): Builder
    {
        return $query->whereDate('expiry_date', '>', now()->addDays(self::EXPIRING_SOON_DAYS)->toDateString());
    }

    /**
     * URL publik foto bahan makanan (mendukung storage lokal maupun URL eksternal Supabase).
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => app(FoodPhotoStorageService::class)->resolveUrl($this->photo_path),
        );
    }

    /**
     * Hitung sisa hari kedaluwarsa secara dinamis.
     */
    protected function daysRemaining(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (! $this->expiry_date) {
                    return 0;
                }
                $today = Carbon::today();
                $expiry = Carbon::parse($this->expiry_date)->startOfDay();

                return (int) $today->diffInDays($expiry, false);
            }
        );
    }

    /**
     * Status kondisi berdasarkan sisa hari (safe, expiring_soon, expired).
     */
    protected function conditionStatus(): Attribute
    {
        return Attribute::make(
            get: function () {
                $days = $this->days_remaining;
                if ($days < 0) {
                    return 'expired';
                }
                if ($days <= self::EXPIRING_SOON_DAYS) {
                    return 'expiring_soon';
                }

                return 'safe';
            }
        );
    }

    /**
     * Label kondisi yang ramah pengguna.
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                $days = $this->days_remaining;
                if ($days < 0) {
                    $abs = abs($days);

                    return "Kedaluwarsa {$abs} hari lalu";
                }
                if ($days === 0) {
                    return 'Kedaluwarsa Hari Ini!';
                }
                if ($days === 1) {
                    return 'Besok Kedaluwarsa';
                }
                if ($days <= self::EXPIRING_SOON_DAYS) {
                    return "Segera Olah ({$days} hari lagi)";
                }

                return "Aman ({$days} hari lagi)";
            }
        );
    }

    /**
     * Warna tema kartu berdasarkan kategori bahan makanan.
     */
    protected function cardColor(): Attribute
    {
        return Attribute::make(
            get: function () {
                $cat = strtolower((string) $this->category);

                return match (true) {
                    str_contains($cat, 'sayur') => '#1A3D30',
                    str_contains($cat, 'daging') => '#8C6136',
                    str_contains($cat, 'ikan') => '#155E75',
                    str_contains($cat, 'susu') => '#1E3A8A',
                    str_contains($cat, 'buah') => '#B07D48',
                    str_contains($cat, 'telur') || str_contains($cat, 'protein') => '#B45309',
                    str_contains($cat, 'bumbu') => '#4E7862',
                    str_contains($cat, 'minum') => '#0F766E',
                    default => '#244D3D',
                };
            }
        );
    }

    /**
     * Ikon emoji yang sesuai dengan kategori bahan makanan.
     */
    protected function categoryIcon(): Attribute
    {
        return Attribute::make(
            get: function () {
                $cat = strtolower((string) $this->category);

                return match (true) {
                    str_contains($cat, 'sayur') => '🥬',
                    str_contains($cat, 'buah') => '🍎',
                    str_contains($cat, 'daging') => '🥩',
                    str_contains($cat, 'ikan') => '🐟',
                    str_contains($cat, 'susu') => '🥛',
                    str_contains($cat, 'telur') || str_contains($cat, 'protein') => '🥚',
                    str_contains($cat, 'minum') => '🧃',
                    str_contains($cat, 'bumbu') => '🧄',
                    str_contains($cat, 'kemasan') => '🥫',
                    default => '🧺',
                };
            }
        );
    }

    /**
     * Normalisasi string kategori (termasuk alias lama/input bebas) ke daftar CATEGORIES resmi.
     */
    public static function normalizeCategory(string $category): string
    {
        $trimmed = trim($category);
        if (in_array($trimmed, self::CATEGORIES, true)) {
            return $trimmed;
        }

        $cat = strtolower($trimmed);

        return match (true) {
            str_contains($cat, 'sayur') => 'Sayuran',
            str_contains($cat, 'buah') => 'Buah-buahan',
            str_contains($cat, 'daging') || str_contains($cat, 'unggas') => 'Daging',
            str_contains($cat, 'ikan') || str_contains($cat, 'seafood') => 'Ikan',
            str_contains($cat, 'susu') || str_contains($cat, 'yogurt') || str_contains($cat, 'keju') => 'Susu dan produk olahan',
            str_contains($cat, 'telur') || str_contains($cat, 'protein') || str_contains($cat, 'tahu') || str_contains($cat, 'tempe') => 'Telur & Protein',
            str_contains($cat, 'minum') => 'Minuman',
            str_contains($cat, 'bumbu') || str_contains($cat, 'rempah') => 'Bumbu dapur',
            str_contains($cat, 'kemasan') || str_contains($cat, 'pantry') || str_contains($cat, 'sarapan') || str_contains($cat, 'roti') => 'Makanan kemasan',
            default => 'Lainnya',
        };
    }

    /**
     * Estimasi masa simpan default (hari) berdasarkan kategori bahan makanan.
     */
    public static function defaultShelfLifeDaysForCategory(string $category): int
    {
        $cat = strtolower($category);

        return match (true) {
            str_contains($cat, 'daging') || str_contains($cat, 'ikan') => 30,
            str_contains($cat, 'sayur') => 5,
            str_contains($cat, 'buah') => 6,
            str_contains($cat, 'susu') => 7,
            str_contains($cat, 'telur') || str_contains($cat, 'protein') => 14,
            str_contains($cat, 'bumbu') || str_contains($cat, 'kemasan') => 60,
            default => 7,
        };
    }

    /**
     * Rekomendasi lokasi penyimpanan default berdasarkan kategori.
     */
    public static function defaultStorageForCategory(string $category): string
    {
        $cat = strtolower($category);

        return match (true) {
            str_contains($cat, 'daging') || str_contains($cat, 'ikan') => 'Freezer',
            str_contains($cat, 'sayur') || str_contains($cat, 'buah') => 'Crisper Box',
            str_contains($cat, 'susu') || str_contains($cat, 'minum') => 'Kulkas',
            str_contains($cat, 'bumbu') || str_contains($cat, 'pantry') || str_contains($cat, 'kemasan') => 'Rak dapur',
            default => 'Kulkas Bawah',
        };
    }
}
