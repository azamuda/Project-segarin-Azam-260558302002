<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\ShoppingItem;
use App\Services\CatalogService;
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
     * Pindahkan semua item yang sudah dibeli ke inventaris sekaligus.
     */
    public function moveAllPurchasedToInventory(): void
    {
        $completedItems = ShoppingItem::where('user_id', auth()->id())
            ->where('is_purchased', true)
            ->get();

        if ($completedItems->isEmpty()) {
            return;
        }

        $count = $completedItems->count();
        foreach ($completedItems as $shopItem) {
            $this->transferShoppingItemToFood($shopItem);
        }

        $this->syncAppShell();
        $this->dispatch('notify', message: "✨ {$count} bahan belanjaan berhasil dipindahkan ke Inventaris Stok!");
    }

    private function transferShoppingItemToFood(ShoppingItem $shopItem): void
    {
        [$qty, $unit] = $this->parseQuantityAndUnit($shopItem->quantity);
        $normalizedCategory = FoodItem::normalizeCategory($shopItem->category);
        $shelfLifeDays = FoodItem::defaultShelfLifeDaysForCategory($normalizedCategory);

        FoodItem::create([
            'user_id' => auth()->id(),
            'name' => $shopItem->name,
            'category' => $normalizedCategory,
            'storage' => FoodItem::defaultStorageForCategory($normalizedCategory),
            'quantity' => $qty,
            'unit' => $unit,
            'purchase_date' => now()->toDateString(),
            'expiry_date' => now()->addDays($shelfLifeDays)->toDateString(),
            'status' => 'active',
            'notes' => 'Otomatis dipindahkan dari daftar belanja.',
        ]);

        $shopItem->delete();
    }

    /**
     * Pisahkan string seperti "2 kg" atau "1 ikat" menjadi [jumlah, satuan].
     *
     * @return array{0: string, 1: string}
     */
    private function parseQuantityAndUnit(string $raw): array
    {
        $trimmed = trim($raw);
        if (preg_match('/^([0-9]+(?:[.,][0-9]+)?)\s*(.+)$/', $trimmed, $matches)) {
            $qty = str_replace(',', '.', trim($matches[1]));

            return [(float) $qty > 0 ? $qty : '1', trim($matches[2])];
        }

        if (preg_match('/^([0-9]+(?:[.,][0-9]+)?)$/', $trimmed, $matches)) {
            $qty = str_replace(',', '.', trim($matches[1]));

            return [(float) $qty > 0 ? $qty : '1', 'pcs'];
        }

        return ['1', $trimmed !== '' ? $trimmed : 'pcs'];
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
