<?php

namespace App\Livewire\User;

use App\Services\CatalogService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Tips Penyimpanan Makanan — SegarIn')]
class StorageTips extends Component
{
    public string $selectedCategory = 'all'; // all, sayuran, buah, daging, ikan, minuman, pantry

    public string $search = '';

    public function render()
    {
        $allTips = app(CatalogService::class)->getStorageTips();

        $filteredTips = collect($allTips)
            ->when($this->selectedCategory !== 'all', fn ($c) => $c->where('category', $this->selectedCategory))
            ->when($this->search !== '', function ($c) {
                $q = strtolower($this->search);

                return $c->filter(fn ($tip) => str_contains(strtolower($tip['title']), $q)
                    || str_contains(strtolower($tip['do']), $q)
                    || str_contains(strtolower($tip['storage']), $q));
            });

        return view('livewire.user.storage-tips', [
            'tips' => $filteredTips,
        ]);
    }
}
