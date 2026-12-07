<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Models\ShoppingItem;
use App\Services\FoodPhotoStorageService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use RuntimeException;

#[Layout('components.layouts.app')]
#[Title('Inventaris Stok — SegarIn')]
class InventoryManager extends Component
{
    use SyncsAppShell, WithFileUploads, WithPagination;

    #[Url(history: true)]
    public string $search = '';

    #[Url]
    public string $category = 'all';

    #[Url]
    public string $storage = 'all';

    #[Url]
    public string $statusFilter = 'all'; // all, safe, expiring_soon, expired

    #[Url]
    public string $sortBy = 'expiry_asc'; // expiry_asc, expiry_desc, name_asc, newest

    // State Modal Form Tambah / Edit
    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public $photo = null;

    public ?string $existingPhotoPath = null;

    public string $itemCategory = 'Sayuran';

    public string $itemStorage = 'Kulkas';

    public string $quantity = '1';

    public string $unit = 'pcs';

    public int|float|string|null $purchasePrice = 0;

    public string $purchaseDate = '';

    public string $expiryDate = '';

    public string $notes = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingStorage(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSortBy(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category', 'storage', 'statusFilter', 'sortBy']);
        $this->category = 'all';
        $this->storage = 'all';
        $this->statusFilter = 'all';
        $this->sortBy = 'expiry_asc';
        $this->resetPage();
    }

    public function setExpiryPreset(int $days): void
    {
        try {
            $base = $this->purchaseDate ? Carbon::parse($this->purchaseDate) : now();
        } catch (\Throwable) {
            $base = now();
        }

        $this->expiryDate = $base->addDays($days)->format('Y-m-d');
    }

    public function updatedItemCategory(string $value): void
    {
        if (! $this->editingId) {
            $this->itemStorage = FoodItem::defaultStorageForCategory($value);
        }
    }

    public function removePhoto(): void
    {
        $this->photo = null;
        $this->existingPhotoPath = null;
    }

    public function openCreateModal(): void
    {
        $this->reset(['editingId', 'name', 'photo', 'existingPhotoPath', 'notes', 'purchasePrice']);
        $this->resetValidation();
        $this->itemCategory = 'Sayuran';
        $this->itemStorage = 'Kulkas';
        $this->quantity = '1';
        $this->unit = 'pcs';
        $this->purchaseDate = now()->format('Y-m-d');
        $this->expiryDate = now()->addDays(7)->format('Y-m-d');
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $item = FoodItem::where('user_id', auth()->id())->findOrFail($id);
        $this->resetValidation();
        $this->editingId = $item->id;
        $this->name = $item->name;
        $this->existingPhotoPath = $item->photo_path;
        $this->photo = null;
        $this->itemCategory = $item->category;
        $this->itemStorage = $item->storage;
        $this->quantity = (string) $item->quantity;
        $this->unit = $item->unit;
        $this->purchasePrice = (float) ($item->purchase_price ?? 0);
        $this->purchaseDate = $item->purchase_date ? $item->purchase_date->format('Y-m-d') : now()->format('Y-m-d');
        $this->expiryDate = $item->expiry_date->format('Y-m-d');
        $this->notes = $item->notes ?? '';
        $this->showModal = true;
    }

    public function saveItem(FoodPhotoStorageService $photoStorage): void
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'itemCategory' => 'required|string',
            'itemStorage' => 'required|string',
            'quantity' => 'required|string|max:20',
            'unit' => 'required|string|max:20',
            'purchasePrice' => 'nullable|numeric|min:0',
            'purchaseDate' => 'nullable|date',
            'expiryDate' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);

        if ($this->photo && ! $photoStorage->canStorePhotos()) {
            $this->addError(
                'photo',
                'Unggah foto di Vercel memerlukan konfigurasi Supabase Storage (SUPABASE_URL & SUPABASE_SERVICE_ROLE_KEY). Kosongkan foto untuk menyimpan bahan tanpa gambar.'
            );

            return;
        }

        $data = [
            'name' => $this->name,
            'category' => FoodItem::normalizeCategory($this->itemCategory),
            'storage' => $this->itemStorage,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'purchase_price' => is_numeric($this->purchasePrice) ? (float) $this->purchasePrice : 0.0,
            'purchase_date' => $this->purchaseDate ?: null,
            'expiry_date' => $this->expiryDate,
            'notes' => $this->notes,
        ];

        if ($this->editingId) {
            $item = FoodItem::where('user_id', auth()->id())->findOrFail($this->editingId);
            if ($this->photo) {
                try {
                    $newPhotoPath = $photoStorage->store($this->photo);
                } catch (RuntimeException $e) {
                    $this->addError('photo', $e->getMessage());

                    return;
                }

                if ($item->photo_path) {
                    $photoStorage->delete($item->photo_path);
                }

                $data['photo_path'] = $newPhotoPath;
            } elseif ($this->existingPhotoPath === null && $item->photo_path) {
                $photoStorage->delete($item->photo_path);
                $data['photo_path'] = null;
            }
            $item->update($data);
            $this->dispatch('notify', message: "Stok {$item->name} berhasil diperbarui!");
        } else {
            if ($this->photo) {
                try {
                    $data['photo_path'] = $photoStorage->store($this->photo);
                } catch (RuntimeException $e) {
                    $this->addError('photo', $e->getMessage());

                    return;
                }
            }
            $data['user_id'] = auth()->id();
            $data['status'] = 'active';
            $item = FoodItem::create($data);
            $this->dispatch('notify', message: "Bahan {$item->name} berhasil ditambahkan ke inventaris!");
        }

        $this->syncAppShell();
        $this->showModal = false;
        $this->reset(['editingId', 'name', 'photo', 'existingPhotoPath', 'notes']);
    }

    public function addToShoppingList(int $id): void
    {
        $item = FoodItem::where('user_id', auth()->id())->findOrFail($id);

        $alreadyListed = ShoppingItem::where('user_id', auth()->id())
            ->where('is_purchased', false)
            ->where('name', $item->name)
            ->exists();

        if (! $alreadyListed) {
            ShoppingItem::create([
                'user_id' => auth()->id(),
                'name' => $item->name,
                'category' => $item->category,
                'quantity' => trim("{$item->quantity} {$item->unit}"),
                'is_purchased' => false,
            ]);
            $this->syncAppShell();
            $this->dispatch('notify', message: "🛒 {$item->name} ditambahkan ke Daftar Belanja!");
        } else {
            $this->dispatch('notify', message: "🛒 {$item->name} sudah ada di Daftar Belanja.");
        }
    }

    public function markAsConsumed(int $id): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->where('status', 'active')
            ->find($id);

        if (! $item) {
            return;
        }

        $item->update([
            'consumed_at' => now(),
            'status' => 'consumed',
        ]);

        FoodUsage::create([
            'user_id' => auth()->id(),
            'food_item_id' => $item->id,
            'item_name' => $item->name,
            'category' => $item->category,
            'quantity' => $item->quantity,
            'unit' => $item->unit,
            'type' => 'consumed',
            'reason' => 'Diolah dari Inventaris Dapur',
            'estimated_cost' => $item->purchase_price ?? 0,
            'used_at' => now(),
        ]);

        $this->syncAppShell();
        $this->dispatch('notify', message: "✨ {$item->name} telah berhasil diolah/dikonsumsi!");
    }

    public function markAsWasted(int $id, string $reason = 'Kedaluwarsa/Rusak'): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->where('status', 'active')
            ->find($id);

        if (! $item) {
            return;
        }

        $item->update([
            'consumed_at' => now(),
            'status' => 'wasted',
        ]);

        FoodUsage::create([
            'user_id' => auth()->id(),
            'food_item_id' => $item->id,
            'item_name' => $item->name,
            'category' => $item->category,
            'quantity' => $item->quantity,
            'unit' => $item->unit,
            'type' => 'wasted',
            'reason' => $reason,
            'estimated_cost' => $item->purchase_price ?? 0,
            'used_at' => now(),
        ]);

        $this->syncAppShell();
        $this->dispatch('notify', message: "🗑️ {$item->name} dicatat sebagai food waste.");
    }

    public function deleteItem(int $id, FoodPhotoStorageService $photoStorage): void
    {
        $item = FoodItem::where('user_id', auth()->id())->find($id);

        if (! $item) {
            return;
        }

        $name = $item->name;
        if ($item->photo_path) {
            $photoStorage->delete($item->photo_path);
        }
        $item->delete();
        $this->syncAppShell();
        $this->dispatch('notify', message: "🗑️ {$name} telah dihapus dari inventaris.");
    }

    public function render()
    {
        $userId = auth()->id();

        $today = now()->toDateString();
        $threeDaysLater = now()->addDays(3)->toDateString();

        $query = FoodItem::query()
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->when($this->search, fn ($q) => $q->whereLike('name', "%{$this->search}%"))
            ->when($this->category !== 'all', fn ($q) => $q->where('category', $this->category))
            ->when($this->storage !== 'all', fn ($q) => $q->where('storage', $this->storage))
            ->when($this->statusFilter === 'safe', fn ($q) => $q->where('expiry_date', '>', $threeDaysLater))
            ->when($this->statusFilter === 'expiring_soon', fn ($q) => $q->whereBetween('expiry_date', [$today, $threeDaysLater]))
            ->when($this->statusFilter === 'expired', fn ($q) => $q->where('expiry_date', '<', $today));

        match ($this->sortBy) {
            'expiry_desc' => $query->orderBy('expiry_date', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            default => $query->orderBy('expiry_date', 'asc'),
        };

        $items = $query->paginate(9);

        $categories = FoodItem::CATEGORIES;
        $storageLocations = FoodItem::STORAGE_LOCATIONS;

        $hasActiveFilters = $this->search !== ''
            || $this->category !== 'all'
            || $this->storage !== 'all'
            || $this->statusFilter !== 'all';

        return view('livewire.user.inventory-manager', [
            'items' => $items,
            'categories' => $categories,
            'storageLocations' => $storageLocations,
            'hasActiveFilters' => $hasActiveFilters,
            'existingPhotoUrl' => app(FoodPhotoStorageService::class)->resolveUrl($this->existingPhotoPath),
        ]);
    }
}
