<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Services\CatalogService;
use App\Services\FoodInventoryService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Riwayat Penggunaan & Food Waste — SegarIn')]
class UsageHistory extends Component
{
    use SyncsAppShell, WithPagination;

    public string $search = '';

    public string $typeFilter = 'all'; // all, consumed, wasted

    public string $timeRange = 'all'; // all, 7_days, 30_days

    // State Modal Catat Penggunaan Baru
    public bool $showModal = false;

    public ?int $selectedFoodItemId = null;

    public string $itemName = '';

    public string $category = 'Sayuran';

    public string $quantity = '1';

    public string $unit = 'pcs';

    public string $type = 'consumed'; // consumed, wasted

    public string $reason = '';

    public int|float|string|null $estimatedCost = 0;

    public string $usedDate = '';

    public function mount(): void
    {
        $this->usedDate = now()->format('Y-m-d');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatingTimeRange(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedFoodItemId($value): void
    {
        if ($value) {
            $item = FoodItem::where('user_id', auth()->id())
                ->active()
                ->find($value);
            if ($item) {
                $this->itemName = $item->name;
                $this->category = $item->category;
                $this->quantity = (string) $item->quantity;
                $this->unit = $item->unit;
                $this->estimatedCost = (float) ($item->purchase_price ?? 0);
            }
        } else {
            $this->reset(['itemName', 'estimatedCost']);
            $this->category = 'Sayuran';
            $this->quantity = '1';
            $this->unit = 'pcs';
        }
    }

    public function openModal(): void
    {
        $this->reset(['selectedFoodItemId', 'itemName', 'reason', 'estimatedCost']);
        $this->resetValidation();
        $this->category = 'Sayuran';
        $this->quantity = '1';
        $this->unit = 'pcs';
        $this->type = 'consumed';
        $this->usedDate = now()->format('Y-m-d');
        $this->showModal = true;
    }

    public function saveUsage(FoodInventoryService $inventoryService): void
    {
        $this->quantity = str_replace(',', '.', trim((string) $this->quantity));

        $this->validate([
            'itemName' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'unit' => ['required', 'string', 'max:20'],
            'type' => ['required', 'in:consumed,wasted'],
            'reason' => ['nullable', 'string', 'max:255'],
            'estimatedCost' => ['nullable', 'numeric', 'min:0'],
            'usedDate' => ['required', 'date'],
        ]);

        $linkedItem = $this->selectedFoodItemId
            ? FoodItem::where('user_id', auth()->id())
                ->active()
                ->find($this->selectedFoodItemId)
            : null;

        $usedAt = Carbon::parse($this->usedDate.' '.now()->format('H:i:s'));
        $reason = $this->reason ?: ($this->type === 'consumed' ? 'Diolah untuk makanan keluarga' : 'Kedaluwarsa atau rusak');
        $overrideCost = is_numeric($this->estimatedCost) ? (float) $this->estimatedCost : null;

        if ($linkedItem) {
            $deductAmount = $inventoryService->parseNumericQuantity($this->quantity);

            if ($this->type === 'consumed') {
                $inventoryService->consumeItem($linkedItem, $deductAmount, $reason, $usedAt, $overrideCost);
            } else {
                $inventoryService->wasteItem($linkedItem, $deductAmount, $reason, $usedAt, $overrideCost);
            }
        } else {
            $allowedCategories = app(CatalogService::class)->getCategoryNames();
            $trimmedCategory = trim($this->category);
            $resolvedCategory = in_array($trimmedCategory, $allowedCategories, true)
                ? $trimmedCategory
                : FoodItem::normalizeCategory($trimmedCategory);

            FoodUsage::create([
                'user_id' => auth()->id(),
                'food_item_id' => null,
                'item_name' => $this->itemName,
                'category' => $resolvedCategory,
                'quantity' => $this->quantity,
                'unit' => $this->unit,
                'type' => $this->type,
                'reason' => $reason,
                'estimated_cost' => $overrideCost ?? 0.0,
                'used_at' => $usedAt,
            ]);
        }

        $this->syncAppShell();
        $this->showModal = false;
        $this->dispatch('notify', message: 'Catatan penggunaan bahan makanan berhasil disimpan!');
    }

    public function deleteUsage(int $id): void
    {
        $usage = FoodUsage::where('user_id', auth()->id())->find($id);

        if (! $usage) {
            return;
        }

        $usage->delete();
        $this->dispatch('notify', message: 'Riwayat penggunaan berhasil dihapus.');
    }

    public function render()
    {
        $userId = auth()->id();
        $cleanSearch = mb_substr(trim($this->search), 0, 100);

        $query = FoodUsage::where('user_id', $userId)
            ->when($cleanSearch !== '', fn ($q) => $q->whereLike('item_name', "%{$cleanSearch}%"))
            ->when($this->typeFilter !== 'all', fn ($q) => $q->where('type', $this->typeFilter))
            ->when($this->timeRange === '7_days', fn ($q) => $q->where('used_at', '>=', now()->subDays(7)))
            ->when($this->timeRange === '30_days', fn ($q) => $q->where('used_at', '>=', now()->subDays(30)))
            ->orderBy('used_at', 'desc');

        $usages = $query->paginate(10);

        // Agregat dalam satu query SQL
        $aggregates = FoodUsage::where('user_id', $userId)
            ->selectRaw(
                "COALESCE(SUM(CASE WHEN type = 'consumed' THEN 1 ELSE 0 END), 0) as total_consumed, "
                ."COALESCE(SUM(CASE WHEN type = 'wasted' THEN 1 ELSE 0 END), 0) as total_wasted, "
                ."COALESCE(SUM(CASE WHEN type = 'wasted' THEN estimated_cost ELSE 0 END), 0) as total_loss"
            )
            ->first();

        $totalConsumed = (int) ($aggregates->total_consumed ?? 0);
        $totalWasted = (int) ($aggregates->total_wasted ?? 0);
        $totalLoss = (float) ($aggregates->total_loss ?? 0);

        $activeInventory = FoodItem::where('user_id', $userId)
            ->active()
            ->orderBy('expiry_date', 'asc')
            ->limit(100)
            ->get();

        $usableInventory = $activeInventory
            ->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0)
            ->values();

        $expiredInventory = $activeInventory
            ->filter(fn (FoodItem $item): bool => $item->days_remaining < 0)
            ->values();

        return view('livewire.user.usage-history', [
            'usages' => $usages,
            'totalConsumed' => $totalConsumed,
            'totalWasted' => $totalWasted,
            'totalLoss' => $totalLoss,
            'activeInventory' => $activeInventory,
            'usableInventory' => $usableInventory,
            'expiredInventory' => $expiredInventory,
            'categories' => app(CatalogService::class)->getCategoryNames(),
        ]);
    }
}
