<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Services\KitchenAiService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Saran Menu Olahan — SegarIn')]
class RecipeSuggestions extends Component
{
    use SyncsAppShell;

    #[Url]
    public string $search = '';

    #[Url]
    public string $selectedCategory = 'all';

    public string $preference = '';

    /** @var array<string, mixed>|null */
    public ?array $smartPlan = null;

    public function mount(KitchenAiService $aiService): void
    {
        $activeItems = FoodItem::where('user_id', auth()->id())
            ->where('status', 'active')
            ->get();

        $this->smartPlan = $aiService->generateLocalPlan($activeItems);
    }

    public function generateSmartPlan(KitchenAiService $aiService): void
    {
        $activeItems = FoodItem::where('user_id', auth()->id())
            ->where('status', 'active')
            ->get();

        $this->smartPlan = $aiService->generateMealPlan($activeItems, trim($this->preference));

        $modeText = $this->smartPlan['mode'] === 'ai' ? 'Gemini AI' : 'Smart Local Engine';
        $this->dispatch('notify', message: "✨ Rekomendasi menu berhasil diracik ulang ({$modeText})!");
    }

    public function cookRecipe(array $ingredientNames, string $recipeTitle = 'Resep Pilihan'): void
    {
        $userId = auth()->id();
        $deductedNames = [];

        foreach ($ingredientNames as $name) {
            $item = FoodItem::where('user_id', $userId)
                ->where('status', 'active')
                ->whereDate('expiry_date', '>=', now()->toDateString())
                ->whereLike('name', "%{$name}%")
                ->orderBy('expiry_date', 'asc')
                ->first();

            if ($item) {
                $item->update([
                    'consumed_at' => now(),
                    'status' => 'consumed',
                ]);

                FoodUsage::create([
                    'user_id' => $userId,
                    'food_item_id' => $item->id,
                    'item_name' => $item->name,
                    'category' => $item->category,
                    'quantity' => $item->quantity,
                    'unit' => $item->unit,
                    'type' => 'consumed',
                    'reason' => "Diolah melalui resep: {$recipeTitle}",
                    'estimated_cost' => $item->purchase_price ?? 0,
                    'used_at' => now(),
                ]);

                $deductedNames[] = $item->name;
            }
        }

        if (count($deductedNames) > 0) {
            $activeItems = FoodItem::where('user_id', $userId)
                ->where('status', 'active')
                ->get();
            $this->smartPlan = app(KitchenAiService::class)->generateLocalPlan($activeItems, trim($this->preference));
            $this->syncAppShell();

            $list = implode(', ', $deductedNames);
            $this->dispatch('notify', message: "🎉 {$recipeTitle} selesai diolah! Stok dipotong: {$list}.");
        } else {
            $this->dispatch('notify', message: "🍳 {$recipeTitle} ditandai selesai dimasak (tidak ada stok aktif layak konsumsi yang cocok untuk dipotong).");
        }
    }

    public function render()
    {
        $userId = auth()->id();
        $activeItems = FoodItem::where('user_id', $userId)
            ->where('status', 'active')
            ->get();

        $usableItems = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0);

        $expiringItems = $usableItems->filter(fn ($item) => $item->days_remaining <= 3);

        // Basis data kurasi resep cerdas anti-food waste
        $recipeTemplates = [
            [
                'title' => 'Tumis Sayur Hijau Bawang Gurih',
                'category' => 'Sayuran',
                'prep_time' => '10 Menit',
                'difficulty' => 'Sangat Mudah',
                'keyword' => 'Bayam',
                'matched_ingredients' => ['Bayam', 'Bawang Putih'],
                'description' => 'Menu cepat saji kaya zat besi untuk menghabiskan sayuran berdaun hijau sebelum layu.',
                'steps' => [
                    'Panaskan 1 sdm minyak zaitun atau minyak kelapa.',
                    'Tumis 2 siung bawang putih cincang hingga harum kekuningan.',
                    'Masukkan sayuran hijau, bumbui sedikit garam, merica, dan 1 sdt saus tiram.',
                    'Masak api besar selama 2 menit agar tetap renyah bernutrisi.',
                ],
            ],
            [
                'title' => 'Sup Ayam Hangat Wortel & Seledri',
                'category' => 'Daging & Sayur',
                'prep_time' => '25 Menit',
                'difficulty' => 'Mudah',
                'keyword' => 'Ayam',
                'matched_ingredients' => ['Ayam', 'Wortel'],
                'description' => 'Kaldu bening menenangkan yang menghangatkan tubuh dan memadukan protein serta sayuran akar.',
                'steps' => [
                    'Rebus potongan ayam dengan air mendidih selama 10 menit untuk kaldu bening.',
                    'Masukkan wortel dan rempah aromatik (bawang putih geprek & daun bawang).',
                    'Beri garam, lada putih, dan sejumput pala bubuk.',
                    'Taburi seledri cincang dan bawang goreng sebelum dihidangkan.',
                ],
            ],
            [
                'title' => 'Sambal Ceri Goreng Terasi Segar',
                'category' => 'Buah & Bumbu',
                'prep_time' => '12 Menit',
                'difficulty' => 'Mudah',
                'keyword' => 'Tomat',
                'matched_ingredients' => ['Tomat', 'Cabai'],
                'description' => 'Solusi terbaik menyelamatkan tomat ceri yang kulitnya mulai melunak menjadi sambal pedas manis.',
                'steps' => [
                    'Belah dua tomat ceri yang ada di kulkas.',
                    'Goreng bersama cabai rawit dan bawang merah hingga layu wangi.',
                    'Ulek kasar bersama terasi bakar, garam, dan gula merah.',
                    'Tumis sebentar kembali dengan sedikit minyak hingga matang sempurna.',
                ],
            ],
            [
                'title' => 'Frittata Telur Sayuran Oven/Teflon',
                'category' => 'Telur & Campuran',
                'prep_time' => '15 Menit',
                'difficulty' => 'Sangat Mudah',
                'keyword' => 'Telur',
                'matched_ingredients' => ['Telur', 'Wortel'],
                'description' => 'Kocokan telur lembut yang menampung segala sisa sayuran kulkas menjadi sarapan mewah.',
                'steps' => [
                    'Kocok 3-4 butir telur bersama sedikit susu, garam, dan lada.',
                    'Cincang halus sisa sayuran (wortel, bayam, atau buncis).',
                    'Tuang ke teflon anti lengket dengan api kecil, tutup hingga matang merata.',
                    'Sajikan hangat bersama saus sambal favorit keluarga.',
                ],
            ],
            [
                'title' => 'Ikan Goreng Bumbu Kuning Kemangi',
                'category' => 'Ikan & Seafood',
                'prep_time' => '20 Menit',
                'difficulty' => 'Mudah',
                'keyword' => 'Ikan',
                'matched_ingredients' => ['Ikan', 'Kunyit', 'Bawang Putih'],
                'description' => 'Marinasi ikan segar dengan bumbu kuning aromatik agar tahan lebih lama dan gurih meresap.',
                'steps' => [
                    'Haluskan bawang putih, kunyit, ketumbar, dan garam.',
                    'Balurkan bumbu ke ikan dan diamkan 15 menit.',
                    'Goreng hingga keemasan, sajikan dengan lalapan segar.',
                ],
            ],
            [
                'title' => 'Smoothie Bowl Pisang & Buah Segar',
                'category' => 'Buah-buahan',
                'prep_time' => '5 Menit',
                'difficulty' => 'Sangat Mudah',
                'keyword' => 'Pisang',
                'matched_ingredients' => ['Pisang', 'Susu'],
                'description' => 'Olahan kilat untuk buah yang sudah sangat matang agar tetap nikmat dan kaya serat.',
                'steps' => [
                    'Potong buah matang (pisang, mangga, atau stroberi) lalu blender dengan susu/yogurt.',
                    'Tuang ke mangkuk dan tambahkan topping granola atau biji chia.',
                    'Sajikan dingin segera.',
                ],
            ],
            [
                'title' => 'Tumis Tahu Tempe Kecap Pedas',
                'category' => 'Protein Nabati',
                'prep_time' => '15 Menit',
                'difficulty' => 'Sangat Mudah',
                'keyword' => 'Tahu',
                'matched_ingredients' => ['Tahu', 'Tempe', 'Cabai'],
                'description' => 'Lauk rumahan hemat dan bergizi untuk mengolah tahu atau tempe sebelum berubah rasa.',
                'steps' => [
                    'Potong dadu tahu/tempe lalu goreng setengah matang.',
                    'Tumis bawang merah, bawang putih, dan cabai hingga harum.',
                    'Masukkan tahu/tempe, beri kecap manis dan sedikit air, masak hingga meresap.',
                ],
            ],
            [
                'title' => 'Roti Panggang Susu Kayu Manis',
                'category' => 'Sarapan & Roti',
                'prep_time' => '10 Menit',
                'difficulty' => 'Sangat Mudah',
                'keyword' => 'Roti',
                'matched_ingredients' => ['Roti', 'Susu', 'Telur'],
                'description' => 'Ubah roti tawar yang hampir kedaluwarsa menjadi French Toast renyah favorit keluarga.',
                'steps' => [
                    'Kocok telur, susu cair, dan sejumput kayu manis bubuk.',
                    'Celupkan lembaran roti tawar ke dalam adonan.',
                    'Panggang di teflon bermentega hingga kedua sisi kecokelatan.',
                ],
            ],
        ];

        $enrichedRecipes = collect($recipeTemplates)->map(function ($recipe) use ($usableItems) {
            $available = [];
            $expiring = [];

            foreach ($recipe['matched_ingredients'] as $ing) {
                $match = $usableItems->first(fn ($item) => str_contains(strtolower($item->name), strtolower($ing)));
                if ($match) {
                    $available[] = $ing;
                    if ($match->days_remaining <= 3) {
                        $expiring[] = $ing;
                    }
                }
            }

            $recipe['available_ingredients'] = $available;
            $recipe['expiring_ingredients'] = $expiring;
            $recipe['match_score'] = (count($expiring) * 10) + count($available);

            return $recipe;
        });

        if ($this->selectedCategory !== 'all') {
            $enrichedRecipes = $enrichedRecipes->filter(
                fn ($r) => str_contains(strtolower($r['category']), strtolower($this->selectedCategory))
            );
        }

        if ($this->search !== '') {
            $q = strtolower($this->search);
            $enrichedRecipes = $enrichedRecipes->filter(
                fn ($r) => str_contains(strtolower($r['title']), $q)
                    || str_contains(strtolower($r['description']), $q)
                    || collect($r['matched_ingredients'])->contains(fn ($i) => str_contains(strtolower($i), $q))
            );
        }

        $sortedRecipes = $enrichedRecipes->sortByDesc('match_score')->values();

        return view('livewire.user.recipe-suggestions', [
            'recipes' => $sortedRecipes,
            'expiringCount' => $expiringItems->count(),
            'isLiveAiConfigured' => app(KitchenAiService::class)->isLiveAiConfigured(),
        ]);
    }
}
