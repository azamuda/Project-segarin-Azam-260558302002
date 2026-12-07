<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use Illuminate\Support\Facades\DB;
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
            $item = FoodItem::where('user_id', auth()->id())->find($value);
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

    public function saveUsage(): void
    {
        $this->validate([
            'itemName' => 'required|string|max:100',
            'category' => 'required|string',
            'quantity' => 'required|string|max:20',
            'unit' => 'required|string|max:20',
            'type' => 'required|in:consumed,wasted',
            'reason' => 'nullable|string|max:255',
            'estimatedCost' => 'nullable|numeric|min:0',
            'usedDate' => 'required|date',
        ]);

        DB::transaction(function () {
            $linkedItem = $this->selectedFoodItemId
                ? FoodItem::where('user_id', auth()->id())
                    ->where('status', 'active')
                    ->find($this->selectedFoodItemId)
                : null;

            FoodUsage::create([
                'user_id' => auth()->id(),
                'food_item_id' => $linkedItem?->id,
                'item_name' => $this->itemName,
                'category' => FoodItem::normalizeCategory($this->category),
                'quantity' => $this->quantity,
                'unit' => $this->unit,
                'type' => $this->type,
                'reason' => $this->reason ?: ($this->type === 'consumed' ? 'Diolah untuk makanan keluarga' : 'Kedaluwarsa atau rusak'),
                'estimated_cost' => is_numeric($this->estimatedCost) ? (float) $this->estimatedCost : 0.0,
                'used_at' => $this->usedDate.' '.now()->format('H:i:s'),
            ]);

            if ($linkedItem) {
                $linkedItem->update([
                    'consumed_at' => now(),
                    'status' => $this->type === 'consumed' ? 'consumed' : 'wasted',
                ]);
            }
        });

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

        $query = FoodUsage::where('user_id', $userId)
            ->when($this->search, fn ($q) => $q->whereLike('item_name', "%{$this->search}%"))
            ->when($this->typeFilter !== 'all', fn ($q) => $q->where('type', $this->typeFilter))
            ->when($this->timeRange === '7_days', fn ($q) => $q->where('used_at', '>=', now()->subDays(7)))
            ->when($this->timeRange === '30_days', fn ($q) => $q->where('used_at', '>=', now()->subDays(30)))
            ->orderBy('used_at', 'desc');

        $usages = $query->paginate(10);

        // Agregat
        $totalConsumed = FoodUsage::where('user_id', $userId)->where('type', 'consumed')->count();
        $totalWasted = FoodUsage::where('user_id', $userId)->where('type', 'wasted')->count();
        $totalLoss = FoodUsage::where('user_id', $userId)->where('type', 'wasted')->sum('estimated_cost');

        $activeInventory = FoodItem::where('user_id', $userId)->where('status', 'active')->get();

        return view('livewire.user.usage-history', [
            'usages' => $usages,
            'totalConsumed' => $totalConsumed,
            'totalWasted' => $totalWasted,
            'totalLoss' => $totalLoss,
            'activeInventory' => $activeInventory,
            'categories' => FoodItem::CATEGORIES,
        ]);
    }
}
