<?php

namespace App\Services;

use App\Models\FoodItem;
use App\Models\FoodUsage;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FoodInventoryService
{
    public function __construct(private readonly FoodPhotoStorageService $photoStorage) {}

    /**
     * Parse nilai numerik dari kolom quantity (mendukung angka bulat maupun desimal titik/koma).
     */
    public function parseNumericQuantity(int|float|string|null $quantity): ?float
    {
        if (is_int($quantity) || is_float($quantity)) {
            $val = round((float) $quantity, 2);

            return $val > 0 ? $val : null;
        }

        $normalized = str_replace(',', '.', trim((string) ($quantity ?? '')));

        if (preg_match('/^([0-9]+(?:\.[0-9]+)?)/', $normalized, $matches)) {
            $value = round((float) $matches[1], 2);

            return $value > 0 ? $value : null;
        }

        return null;
    }

    /**
     * Format angka kuantitas agar ringkas tanpa nol desimal berlebih.
     */
    public function formatQuantity(float $value): string
    {
        return FoodItem::formatNumericQuantity($value);
    }

    /**
     * Catat konsumsi bahan makanan (mendukung pemotongan parsial maupun habiskan seluruhnya).
     *
     * @return array{processed: bool, fully_consumed: bool, item_name: string, remaining_quantity: ?string, used_quantity: string}
     */
    public function consumeItem(
        FoodItem $item,
        ?float $deductAmount = null,
        string $reason = 'Diolah dari Inventaris Dapur',
        ?CarbonInterface $usedAt = null,
        ?float $overrideCost = null
    ): array {
        return $this->recordUsage($item, 'consumed', $deductAmount, $reason, $usedAt, $overrideCost);
    }

    /**
     * Catat food waste bahan makanan (mendukung pemotongan parsial maupun buang seluruhnya).
     *
     * @return array{processed: bool, fully_consumed: bool, item_name: string, remaining_quantity: ?string, used_quantity: string}
     */
    public function wasteItem(
        FoodItem $item,
        ?float $deductAmount = null,
        string $reason = 'Kedaluwarsa/Rusak',
        ?CarbonInterface $usedAt = null,
        ?float $overrideCost = null
    ): array {
        return $this->recordUsage($item, 'wasted', $deductAmount, $reason, $usedAt, $overrideCost);
    }

    /**
     * Temukan item inventaris aktif layak konsumsi yang paling relevan untuk daftar bahan resep.
     *
     * @param  array<int, string>  $ingredientNames
     * @return Collection<int, FoodItem>
     */
    public function matchIngredients(int $userId, array $ingredientNames): Collection
    {
        $cleanIngredients = collect($ingredientNames)
            ->filter(fn ($name): bool => is_string($name) && trim($name) !== '')
            ->map(fn (string $name): string => mb_substr(trim($name), 0, 100))
            ->unique(fn (string $name): string => mb_strtolower($name))
            ->values();

        if ($cleanIngredients->isEmpty()) {
            return collect();
        }

        $candidates = FoodItem::where('user_id', $userId)
            ->active()
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->orderBy('expiry_date', 'asc')
            ->get();

        $matchedItems = collect();
        $matchedIds = [];

        foreach ($cleanIngredients as $needle) {
            $available = $candidates->reject(fn (FoodItem $item): bool => in_array($item->id, $matchedIds, true));
            $matched = $this->findMatchingItem($available, $needle);

            if ($matched) {
                $matchedIds[] = $matched->id;
                $matchedItems->push($matched);
            }
        }

        return $matchedItems;
    }

    /**
     * Potong stok dapur yang cocok dengan daftar bahan resep secara aman dalam satu transaksi.
     *
     * @param  array<int, string>  $ingredientNames
     * @param  array<int, float|null>  $customDeductions  Map food_item_id => jumlah potong (null = habiskan, 0 = lewati)
     * @return array<int, string>
     */
    public function cookIngredients(
        int $userId,
        array $ingredientNames,
        string $recipeTitle = 'Resep Pilihan',
        array $customDeductions = []
    ): array {
        $cleanIngredients = collect($ingredientNames)
            ->filter(fn ($name): bool => is_string($name) && trim($name) !== '')
            ->map(fn (string $name): string => mb_substr(trim($name), 0, 100))
            ->unique(fn (string $name): string => mb_strtolower($name))
            ->values();

        if ($cleanIngredients->isEmpty()) {
            return [];
        }

        return DB::transaction(function () use ($userId, $cleanIngredients, $recipeTitle, $customDeductions): array {
            $candidates = FoodItem::where('user_id', $userId)
                ->active()
                ->whereDate('expiry_date', '>=', now()->toDateString())
                ->orderBy('expiry_date', 'asc')
                ->get();

            $deductedNames = [];
            $consumedIds = [];

            foreach ($cleanIngredients as $needle) {
                $available = $candidates->reject(fn (FoodItem $item): bool => in_array($item->id, $consumedIds, true));
                $matched = $this->findMatchingItem($available, $needle);

                if (! $matched) {
                    continue;
                }

                $deductAmount = null;
                if (array_key_exists($matched->id, $customDeductions)) {
                    $custom = $customDeductions[$matched->id];
                    if ($custom !== null && (float) $custom <= 0.0) {
                        continue;
                    }
                    $deductAmount = $custom !== null ? (float) $custom : null;
                }

                $result = $this->consumeItem(
                    $matched,
                    $deductAmount,
                    "Diolah melalui resep: {$recipeTitle}"
                );

                if ($result['processed']) {
                    $consumedIds[] = $matched->id;
                    $deductedNames[] = $result['fully_consumed']
                        ? $matched->name
                        : "{$matched->name} (-{$result['used_quantity']} {$matched->unit})";
                }
            }

            return $deductedNames;
        });
    }

    /**
     * Cari bahan makanan paling relevan dengan prioritas exact match & kata utuh sebelum substring.
     *
     * @param  Collection<int, FoodItem>  $candidates
     */
    public function findMatchingItem(Collection $candidates, string $needle): ?FoodItem
    {
        $needleLower = mb_strtolower(trim($needle));
        if ($needleLower === '') {
            return null;
        }

        $quoted = preg_quote($needleLower, '/');

        // 1. Kecocokan tepat (exact match)
        $exact = $candidates->first(
            fn (FoodItem $item): bool => mb_strtolower(trim($item->name)) === $needleLower
        );
        if ($exact) {
            return $exact;
        }

        // 2. Diawali oleh kata utuh bahan (misal "Ikan" -> "Ikan Salmon", "Bayam" -> "Bayam Organik")
        $startsWithWord = $candidates->first(
            fn (FoodItem $item): bool => preg_match('/^'.$quoted.'(?![\pL\pN])/u', mb_strtolower(trim($item->name))) === 1
        );
        if ($startsWithWord) {
            return $startsWithWord;
        }

        // Filter pengaman agar bahan utama seperti "Ikan" tidak salah memotong "Keripik Ikan" atau makanan kemasan
        $safeCandidates = $candidates->reject(
            fn (FoodItem $item): bool => $this->isLikelyProcessedOrSnackDerivative($item, $needleLower)
        );

        // 3. Kata utuh di mana saja pada kandidat aman (misal "Fillet Ikan Kakap")
        $wholeWord = $safeCandidates->first(
            fn (FoodItem $item): bool => preg_match('/(?<![\pL\pN])'.$quoted.'(?![\pL\pN])/u', mb_strtolower(trim($item->name))) === 1
        );
        if ($wholeWord) {
            return $wholeWord;
        }

        // 4. Fallback substring aman hanya untuk kata kunci >= 4 karakter
        if (mb_strlen($needleLower) >= 4) {
            return $safeCandidates->first(
                fn (FoodItem $item): bool => str_contains(mb_strtolower($item->name), $needleLower)
            );
        }

        return null;
    }

    /**
     * Proses pencatatan konsumsi / waste di dalam DB transaction dengan pembersihan foto orfan.
     *
     * @return array{processed: bool, fully_consumed: bool, item_name: string, remaining_quantity: ?string, used_quantity: string}
     */
    private function recordUsage(
        FoodItem $item,
        string $type,
        ?float $deductAmount,
        string $reason,
        ?CarbonInterface $usedAt,
        ?float $overrideCost
    ): array {
        $photoToDelete = null;

        $result = DB::transaction(function () use ($item, $type, $deductAmount, $reason, $usedAt, $overrideCost, &$photoToDelete): array {
            $freshItem = FoodItem::whereKey($item->id)->lockForUpdate()->first();

            if (! $freshItem || $freshItem->status !== 'active') {
                return [
                    'processed' => false,
                    'fully_consumed' => false,
                    'item_name' => $item->name,
                    'remaining_quantity' => null,
                    'used_quantity' => (string) $item->quantity,
                ];
            }

            $timestamp = $usedAt ?? now();
            $currentQty = $this->parseNumericQuantity((string) $freshItem->quantity);
            $currentPrice = (float) ($freshItem->purchase_price ?? 0);

            $isPartial = $deductAmount !== null
                && $deductAmount > 0
                && $currentQty !== null
                && $deductAmount < $currentQty;

            if ($isPartial) {
                $remainingQty = max(0.0, round($currentQty - $deductAmount, 2));
                $ratio = $currentQty > 0 ? min(1.0, $deductAmount / $currentQty) : 1.0;
                $usedCost = $overrideCost ?? round($currentPrice * $ratio, 2);
                $remainingPrice = max(0.0, round($currentPrice - $usedCost, 2));

                $formattedRemaining = $this->formatQuantity($remainingQty);
                $formattedUsed = $this->formatQuantity($deductAmount);

                $freshItem->update([
                    'quantity' => $remainingQty,
                    'purchase_price' => $remainingPrice,
                ]);

                FoodUsage::create([
                    'user_id' => $freshItem->user_id,
                    'food_item_id' => $freshItem->id,
                    'item_name' => $freshItem->name,
                    'category' => $freshItem->category,
                    'quantity' => $deductAmount,
                    'unit' => $freshItem->unit,
                    'type' => $type,
                    'reason' => $reason,
                    'estimated_cost' => $usedCost,
                    'used_at' => $timestamp,
                ]);

                return [
                    'processed' => true,
                    'fully_consumed' => false,
                    'item_name' => $freshItem->name,
                    'remaining_quantity' => $formattedRemaining,
                    'used_quantity' => $formattedUsed,
                ];
            }

            $usedQuantityLabel = $deductAmount !== null && $deductAmount > 0 && $currentQty !== null
                ? $this->formatQuantity(min($deductAmount, $currentQty))
                : (string) $freshItem->quantity;

            $photoToDelete = $freshItem->photo_path;

            $freshItem->update([
                'consumed_at' => $timestamp,
                'status' => $type === 'wasted' ? 'wasted' : 'consumed',
                'photo_path' => null,
            ]);

            FoodUsage::create([
                'user_id' => $freshItem->user_id,
                'food_item_id' => $freshItem->id,
                'item_name' => $freshItem->name,
                'category' => $freshItem->category,
                'quantity' => $usedQuantityLabel,
                'unit' => $freshItem->unit,
                'type' => $type,
                'reason' => $reason,
                'estimated_cost' => $overrideCost ?? $currentPrice,
                'used_at' => $timestamp,
            ]);

            return [
                'processed' => true,
                'fully_consumed' => true,
                'item_name' => $freshItem->name,
                'remaining_quantity' => '0',
                'used_quantity' => $usedQuantityLabel,
            ];
        });

        if ($result['processed'] && $result['fully_consumed'] && filled($photoToDelete)) {
            $this->photoStorage->delete($photoToDelete);
        }

        return $result;
    }

    private function isLikelyProcessedOrSnackDerivative(FoodItem $item, string $needleLower): bool
    {
        $nameLower = mb_strtolower($item->name);
        $snackPrefixes = ['keripik', 'kripik', 'kerupuk', 'krupuk', 'biskuit', 'snack', 'abon', 'saus', 'kecap', 'kaldu', 'tepung'];

        foreach ($snackPrefixes as $prefix) {
            if (str_contains($nameLower, $prefix) && ! str_contains($needleLower, $prefix)) {
                return true;
            }
        }

        return $item->category === 'Makanan kemasan'
            && ! str_contains($needleLower, 'kemasan')
            && ! str_contains($needleLower, 'roti');
    }
}
