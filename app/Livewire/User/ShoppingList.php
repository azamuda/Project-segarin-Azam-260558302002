<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\ShoppingItem;
use App\Services\CatalogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Daftar Belanja — SegarIn')]
class ShoppingList extends Component
{
    use SyncsAppShell;

    public string $name = '';

    public string $category = 'Sayuran';

    public string $quantity = '1 ikat';

    // Edit state
    #[Locked]
    public ?int $editingId = null;

    public string $editName = '';

    public string $editCategory = 'Sayuran';

    public string $editQuantity = '';

    public function addItem(): void
    {
        $allowedCategories = array_values(array_unique(array_merge(
            app(CatalogService::class)->getCategoryNames(),
            FoodItem::CATEGORIES
        )));

        $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'string', 'max:50'],
            'category' => ['required', 'string', Rule::in($allowedCategories)],
        ]);

        ShoppingItem::create([
            'user_id' => auth()->id(),
            'name' => $this->name,
            'category' => $this->category,
            'quantity' => $this->quantity,
            'is_purchased' => false,
        ]);

        $this->reset(['name']);
        $this->quantity = '1 ikat';
        $this->syncAppShell();
        $this->dispatch('notify', message: 'Item berhasil ditambahkan ke rencana belanja!');
    }

    public function startEdit(int $id): void
    {
        $item = ShoppingItem::where('user_id', auth()->id())->find($id);

        if (! $item) {
            return;
        }

        $this->resetValidation();
        $this->editingId = $item->id;
        $this->editName = $item->name;
        $allowedCategories = app(CatalogService::class)->getCategoryNames();
        $trimmed = trim($item->category);

        $this->editCategory = in_array($trimmed, $allowedCategories, true)
            ? $trimmed
            : FoodItem::normalizeCategory($trimmed);
        $this->editQuantity = $item->quantity;
    }

    public function cancelEdit(): void
    {
        $this->reset(['editingId', 'editName', 'editCategory', 'editQuantity']);
        $this->resetValidation();
    }

    public function updateItem(): void
    {
        if (! $this->editingId) {
            return;
        }

        $allowedCategories = array_values(array_unique(array_merge(
            app(CatalogService::class)->getCategoryNames(),
            FoodItem::CATEGORIES
        )));

        $this->validate([
            'editName' => ['required', 'string', 'max:100'],
            'editQuantity' => ['required', 'string', 'max:50'],
            'editCategory' => ['required', 'string', Rule::in($allowedCategories)],
        ]);

        $item = ShoppingItem::where('user_id', auth()->id())->find($this->editingId);

        if (! $item) {
            $this->cancelEdit();

            return;
        }

        $item->update([
            'name' => $this->editName,
            'category' => $this->editCategory,
            'quantity' => $this->editQuantity,
        ]);

        $this->cancelEdit();
        $this->dispatch('notify', message: 'Item belanja berhasil diperbarui!');
    }

    public function toggleItem(int $id): void
    {
        $item = ShoppingItem::where('user_id', auth()->id())->find($id);

        if (! $item) {
            return;
        }

        $item->update([
            'is_purchased' => ! $item->is_purchased,
            'purchased_at' => ! $item->is_purchased ? now() : null,
        ]);
        $this->syncAppShell();
    }

    public function deleteItem(int $id): void
    {
        $item = ShoppingItem::where('user_id', auth()->id())->find($id);

        if (! $item) {
            return;
        }

        $item->delete();
        $this->syncAppShell();
        $this->dispatch('notify', message: 'Item belanja telah dihapus.');
    }

    /**
     * Pindahkan item yang sudah dibeli ke stok inventaris kulkas.
     */
    public function moveToInventory(int $id): void
    {
        $shopItem = ShoppingItem::where('user_id', auth()->id())->find($id);

        if (! $shopItem) {
            return;
        }

        $this->transferShoppingItemToFood($shopItem);
        $this->syncAppShell();
        $this->dispatch('notify', message: "✨ {$shopItem->name} berhasil dipindahkan ke Inventaris Stok!");
    }

    /**
     * Pindahkan semua item yang sudah dibeli ke inventaris sekaligus dalam satu transaksi atomik.
     */
    public function moveAllPurchasedToInventory(): void
    {
        $userId = (int) auth()->id();
        $completedItems = ShoppingItem::where('user_id', $userId)
            ->where('is_purchased', true)
            ->get();

        if ($completedItems->isEmpty()) {
            return;
        }

        $allowedCategories = app(CatalogService::class)->getCategoryNames();
        $today = now()->toDateString();
        $now = now();
        $rows = [];

        foreach ($completedItems as $shopItem) {
            [$qty, $unit] = $this->parseQuantityAndUnit($shopItem->quantity);
            $resolvedCategory = $this->resolveTransferCategory((string) $shopItem->category, $allowedCategories);
            $shelfLifeDays = FoodItem::defaultShelfLifeDaysForCategory($resolvedCategory);

            $rows[] = [
                'user_id' => $userId,
                'name' => $shopItem->name,
                'category' => $resolvedCategory,
                'storage' => FoodItem::defaultStorageForCategory($resolvedCategory),
                'quantity' => FoodItem::normalizeNumericQuantity($qty),
                'unit' => $unit,
                'purchase_price' => 0.0,
                'purchase_date' => $today,
                'expiry_date' => now()->addDays($shelfLifeDays)->toDateString(),
                'status' => 'active',
                'notes' => 'Otomatis dipindahkan dari daftar belanja.',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $ids = $completedItems->pluck('id')->all();

        DB::transaction(function () use ($rows, $userId, $ids): void {
            FoodItem::insert($rows);
            ShoppingItem::where('user_id', $userId)
                ->whereIn('id', $ids)
                ->delete();
        });

        $count = count($rows);
        $this->syncAppShell();
        $this->dispatch('notify', message: "✨ {$count} bahan belanjaan berhasil dipindahkan ke Inventaris Stok!");
    }

    private function transferShoppingItemToFood(ShoppingItem $shopItem): void
    {
        [$qty, $unit] = $this->parseQuantityAndUnit($shopItem->quantity);
        $allowedCategories = app(CatalogService::class)->getCategoryNames();
        $resolvedCategory = $this->resolveTransferCategory((string) $shopItem->category, $allowedCategories);
        $shelfLifeDays = FoodItem::defaultShelfLifeDaysForCategory($resolvedCategory);

        DB::transaction(function () use ($shopItem, $resolvedCategory, $qty, $unit, $shelfLifeDays): void {
            FoodItem::create([
                'user_id' => auth()->id(),
                'name' => $shopItem->name,
                'category' => $resolvedCategory,
                'storage' => FoodItem::defaultStorageForCategory($resolvedCategory),
                'quantity' => $qty,
                'unit' => $unit,
                'purchase_date' => now()->toDateString(),
                'expiry_date' => now()->addDays($shelfLifeDays)->toDateString(),
                'status' => 'active',
                'notes' => 'Otomatis dipindahkan dari daftar belanja.',
            ]);

            $shopItem->delete();
        });
    }

    /**
     * Pertahankan kategori kustom Admin yang aktif, atau normalkan input bebas ke kategori resmi.
     *
     * @param  array<int, string>  $allowedCategories
     */
    private function resolveTransferCategory(string $rawCategory, array $allowedCategories): string
    {
        $trimmed = trim($rawCategory);
        if (in_array($trimmed, $allowedCategories, true)) {
            return $trimmed;
        }

        return FoodItem::normalizeCategory($trimmed);
    }

    /**
     * Pisahkan string seperti "2 kg" atau "1 ikat" menjadi [jumlah, satuan] (maks 20 karakter untuk kolom unit).
     *
     * @return array{0: string, 1: string}
     */
    private function parseQuantityAndUnit(string $raw): array
    {
        $trimmed = trim($raw);
        if (preg_match('/^([0-9]+(?:[.,][0-9]+)?)\s*(.+)$/', $trimmed, $matches)) {
            $qty = str_replace(',', '.', trim($matches[1]));
            $unit = mb_substr(trim($matches[2]), 0, 20);

            return [(float) $qty > 0 ? $qty : '1', $unit !== '' ? $unit : 'pcs'];
        }

        if (preg_match('/^([0-9]+(?:[.,][0-9]+)?)$/', $trimmed, $matches)) {
            $qty = str_replace(',', '.', trim($matches[1]));

            return [(float) $qty > 0 ? $qty : '1', 'pcs'];
        }

        $unit = mb_substr($trimmed, 0, 20);

        return ['1', $unit !== '' ? $unit : 'pcs'];
    }

    public function clearPurchased(): void
    {
        ShoppingItem::where('user_id', auth()->id())
            ->where('is_purchased', true)
            ->delete();

        $this->syncAppShell();
        $this->dispatch('notify', message: 'Seluruh belanjaan selesai telah dibersihkan.');
    }

    public function render()
    {
        $items = ShoppingItem::where('user_id', auth()->id())
            ->orderBy('is_purchased', 'asc')
            ->orderBy('created_at', 'desc')
            ->limit(200)
            ->get();

        $pending = $items->where('is_purchased', false);
        $completed = $items->where('is_purchased', true);

        return view('livewire.user.shopping-list', [
            'pending' => $pending,
            'completed' => $completed,
            'categories' => app(CatalogService::class)->getCategoryNames(),
        ]);
    }
}
