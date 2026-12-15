<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\ShoppingItem;
use App\Services\CatalogService;
use App\Services\FoodInventoryService;
use App\Services\FoodPhotoStorageService;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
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

    #[Locked]
    public ?int $editingId = null;

    public string $name = '';

    public $photo = null;

    #[Locked]
    public ?string $existingPhotoPath = null;

    public string $itemCategory = 'Sayuran';

    public string $itemStorage = 'Kulkas';

    public string $quantity = '1';

    public string $unit = 'pcs';

    public int|float|string|null $purchasePrice = 0;

    public string $purchaseDate = '';

    public string $expiryDate = '';

    public string $notes = '';

    // State Modal Potong Stok Parsial
    public bool $showConsumeModal = false;

    #[Locked]
    public ?int $consumeItemId = null;

    #[Locked]
    public string $consumeItemName = '';

    #[Locked]
    public string $consumeItemUnit = 'pcs';

    #[Locked]
    public float $consumeMaxAmount = 1;

    public string $consumeAmount = '1';

    public string $consumeMode = 'partial'; // partial, all

    public function mount(): void
    {
        if (request()->boolean('create')) {
            $this->openCreateModal();
        }
    }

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
        $allowedCategories = app(CatalogService::class)->getCategoryNames();
        $trimmedCategory = trim($item->category);

        if (in_array($trimmedCategory, $allowedCategories, true)) {
            $this->itemCategory = $trimmedCategory;
        } else {
            $this->itemCategory = FoodItem::normalizeCategory($trimmedCategory);
        }

        $this->itemStorage = in_array($item->storage, FoodItem::STORAGE_LOCATIONS, true)
            ? $item->storage
            : FoodItem::defaultStorageForCategory($this->itemCategory);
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
        $this->quantity = str_replace(',', '.', trim((string) $this->quantity));
        $allowedCategories = array_values(array_unique(array_merge(
            app(CatalogService::class)->getCategoryNames(),
            FoodItem::CATEGORIES
        )));

        $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'itemCategory' => ['required', 'string', Rule::in($allowedCategories)],
            'itemStorage' => ['required', 'string', Rule::in(FoodItem::STORAGE_LOCATIONS)],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'unit' => ['required', 'string', 'max:20'],
            'purchasePrice' => ['nullable', 'numeric', 'min:0'],
            'purchaseDate' => ['nullable', 'date'],
            'expiryDate' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($this->photo && ! $photoStorage->canStorePhotos()) {
            $this->addError(
                'photo',
                'Layanan penyimpanan foto sedang tidak tersedia saat ini. Kosongkan foto untuk menyimpan bahan tanpa gambar.'
            );

            return;
        }

        $trimmedCategory = trim($this->itemCategory);
        $resolvedCategory = in_array($trimmedCategory, $allowedCategories, true)
            ? $trimmedCategory
            : FoodItem::normalizeCategory($trimmedCategory);

        $data = [
            'name' => $this->name,
            'category' => $resolvedCategory,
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
                'quantity' => mb_substr(trim("{$item->quantity} {$item->unit}"), 0, 50),
                'is_purchased' => false,
            ]);
            $this->syncAppShell();
            $this->dispatch('notify', message: "🛒 {$item->name} ditambahkan ke Daftar Belanja!");
        } else {
            $this->dispatch('notify', message: "🛒 {$item->name} sudah ada di Daftar Belanja.");
        }
    }

    public function openConsumeModal(int $id, FoodInventoryService $inventoryService): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->active()
            ->find($id);

        if (! $item) {
            return;
        }

        $parsedQty = $inventoryService->parseNumericQuantity((string) $item->quantity);
        if ($parsedQty === null || $parsedQty <= 1) {
            $this->markAsConsumed($id, $inventoryService);

            return;
        }

        $this->resetValidation();
        $this->consumeItemId = $item->id;
        $this->consumeItemName = $item->name;
        $this->consumeItemUnit = $item->unit;
        $this->consumeMaxAmount = $parsedQty;
        $this->consumeAmount = '1';
        $this->consumeMode = 'partial';
        $this->showConsumeModal = true;
    }

    public function confirmConsume(FoodInventoryService $inventoryService): void
    {
        if (! $this->consumeItemId) {
            return;
        }

        $item = FoodItem::where('user_id', auth()->id())
            ->active()
            ->find($this->consumeItemId);

        if (! $item) {
            $this->showConsumeModal = false;

            return;
        }

        if ($this->consumeMode === 'all') {
            $this->showConsumeModal = false;
            $this->markAsConsumed($item->id, $inventoryService);

            return;
        }

        $maxAmount = $inventoryService->parseNumericQuantity((string) $item->quantity) ?? 1.0;

        $this->consumeAmount = str_replace(',', '.', trim((string) $this->consumeAmount));

        $this->validate([
            'consumeAmount' => ['required', 'numeric', 'gt:0', 'lte:'.$maxAmount],
        ], [
            'consumeAmount.required' => 'Jumlah yang diolah wajib diisi.',
            'consumeAmount.numeric' => 'Jumlah harus berupa angka.',
            'consumeAmount.gt' => 'Jumlah minimal lebih dari 0.',
            'consumeAmount.lte' => 'Jumlah tidak boleh melebihi stok tersedia.',
        ]);

        $amount = (float) $this->consumeAmount;
        $result = $inventoryService->consumeItem($item, $amount, 'Diolah sebagian dari Inventaris Dapur');

        $this->showConsumeModal = false;
        $this->reset(['consumeItemId', 'consumeItemName', 'consumeAmount']);

        if ($result['processed']) {
            $this->syncAppShell();
            $message = $result['fully_consumed']
                ? "✨ {$item->name} telah habis diolah/dikonsumsi!"
                : "✨ {$result['used_quantity']} {$item->unit} {$item->name} diolah. Sisa stok: {$result['remaining_quantity']} {$item->unit}.";
            $this->dispatch('notify', message: $message);
        }
    }

    public function markAsConsumed(int $id, FoodInventoryService $inventoryService): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->active()
            ->find($id);

        if (! $item) {
            return;
        }

        $result = $inventoryService->consumeItem($item, null, 'Diolah dari Inventaris Dapur');

        if ($result['processed']) {
            $this->syncAppShell();
            $this->dispatch('notify', message: "✨ {$item->name} telah berhasil diolah/dikonsumsi!");
        }
    }

    public function markAsWasted(int $id, FoodInventoryService $inventoryService, string $reason = 'Kedaluwarsa/Rusak'): void
    {
        $item = FoodItem::where('user_id', auth()->id())
            ->active()
            ->find($id);

        if (! $item) {
            return;
        }

        $cleanReason = mb_substr(trim($reason), 0, 255);
        $result = $inventoryService->wasteItem($item, null, $cleanReason !== '' ? $cleanReason : 'Kedaluwarsa/Rusak');

        if ($result['processed']) {
            $this->syncAppShell();
            $this->dispatch('notify', message: "🗑️ {$item->name} dicatat sebagai food waste.");
        }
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
        $cleanSearch = mb_substr(trim($this->search), 0, 100);

        $query = FoodItem::query()
            ->where('user_id', $userId)
            ->active()
            ->when($cleanSearch !== '', fn ($q) => $q->whereLike('name', "%{$cleanSearch}%"))
            ->when($this->category !== 'all', fn ($q) => $q->where('category', $this->category))
            ->when($this->storage !== 'all', fn ($q) => $q->where('storage', $this->storage))
            ->when($this->statusFilter === 'safe', fn ($q) => $q->safe())
            ->when($this->statusFilter === 'expiring_soon', fn ($q) => $q->expiringSoon())
            ->when($this->statusFilter === 'expired', fn ($q) => $q->expired());

        match ($this->sortBy) {
            'expiry_desc' => $query->orderBy('expiry_date', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            default => $query->orderBy('expiry_date', 'asc'),
        };

        $items = $query->paginate(9);

        $categories = app(CatalogService::class)->getCategoryNames();
        $storageLocations = FoodItem::STORAGE_LOCATIONS;
        $categoryDefaultStorageMap = [];
        foreach ($categories as $categoryName) {
            $categoryDefaultStorageMap[$categoryName] = FoodItem::defaultStorageForCategory($categoryName);
        }

        $hasActiveFilters = $this->search !== ''
            || $this->category !== 'all'
            || $this->storage !== 'all'
            || $this->statusFilter !== 'all';

        return view('livewire.user.inventory-manager', [
            'items' => $items,
            'categories' => $categories,
            'categoryDefaultStorageMap' => $categoryDefaultStorageMap,
            'storageLocations' => $storageLocations,
            'hasActiveFilters' => $hasActiveFilters,
            'existingPhotoUrl' => app(FoodPhotoStorageService::class)->resolveUrl($this->existingPhotoPath),
        ]);
    }
}
