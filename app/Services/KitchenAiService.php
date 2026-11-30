<?php

namespace App\Services;

use App\Models\FoodItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class KitchenAiService
{
    /**
     * Periksa apakah integrasi Gemini API sudah dikonfigurasi di environment.
     */
    public function isLiveAiConfigured(): bool
    {
        return filled(config('services.gemini.key'));
    }

    /**
     * Hasilkan rekomendasi menu olahan cerdas berdasarkan stok bahan dapur pengguna.
     *
     * @param  Collection<int, FoodItem>  $activeItems
     * @return array{
     *     mode: string,
     *     mode_label: string,
     *     summary: string,
     *     saved_value: float,
     *     urgent_items: array<int, string>,
     *     suggestions: array<int, array{
     *         title: string,
     *         prep_time: string,
     *         difficulty: string,
     *         ingredients: array<int, string>,
     *         steps: array<int, string>,
     *         reason: string
     *     }>
     * }
     */
    public function generateMealPlan(Collection $activeItems, string $preference = ''): array
    {
        if ($activeItems->isEmpty()) {
            return [
                'mode' => $this->isLiveAiConfigured() ? 'ai' : 'local',
                'mode_label' => $this->isLiveAiConfigured() ? 'Gemini AI Aktif' : 'Smart Local Engine',
                'summary' => 'Inventaris dapur Anda masih kosong. Tambahkan bahan makanan terlebih dahulu agar asisten dapat meracik ide menu otomatis.',
                'saved_value' => 0.0,
                'urgent_items' => [],
                'suggestions' => [],
            ];
        }

        if ($this->isLiveAiConfigured()) {
            $aiPlan = $this->requestGeminiPlan($activeItems, $preference);
            if ($aiPlan !== null) {
                return $aiPlan;
            }
        }

        return $this->generateLocalPlan($activeItems, $preference);
    }

    /**
     * Panggil Google Gemini API untuk menyusun rekomendasi resep personal dari stok nyata.
     *
     * @param  Collection<int, FoodItem>  $activeItems
     * @return array{
     *     mode: string,
     *     mode_label: string,
     *     summary: string,
     *     saved_value: float,
     *     urgent_items: array<int, string>,
     *     suggestions: array<int, array{
     *         title: string,
     *         prep_time: string,
     *         difficulty: string,
     *         ingredients: array<int, string>,
     *         steps: array<int, string>,
     *         reason: string
     *     }>
     * }|null
     */
    private function requestGeminiPlan(Collection $activeItems, string $preference): ?array
    {
        $apiKey = (string) config('services.gemini.key');
        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');

        $urgentItems = $activeItems
            ->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0 && $item->days_remaining <= 3)
            ->values();

        $savedValue = (float) $urgentItems->sum(fn (FoodItem $item): float => (float) ($item->purchase_price ?? 0));

        $inventorySummary = $activeItems->take(20)->map(function (FoodItem $item): string {
            return sprintf(
                '- %s (%s %s, kategori: %s, sisa hari: %d)',
                $item->name,
                $item->quantity,
                $item->unit,
                $item->category,
                $item->days_remaining
            );
        })->implode("\n");

        $prefLine = $preference !== '' ? "Preferensi pengguna: {$preference}." : 'Buat menu rumahan Indonesia yang praktis dan hemat waktu.';

        $prompt = <<<PROMPT
Anda adalah asisten koki anti-food-waste untuk aplikasi dapur SegarIn (bahasa Indonesia).
Berikut daftar stok bahan aktif di dapur pengguna:
{$inventorySummary}

{$prefLine}
Prioritaskan bahan dengan sisa hari 0 sampai 3 hari (namun jangan sarankan bahan dengan sisa hari < 0).
Balas HANYA dalam JSON valid dengan struktur:
{
  "summary": "1-2 kalimat ringkasan rekomendasi hari ini",
  "suggestions": [
    {
      "title": "Nama Masakan",
      "prep_time": "15 Menit",
      "difficulty": "Mudah",
      "ingredients": ["Nama bahan sesuai stok"],
      "steps": ["Langkah 1", "Langkah 2", "Langkah 3"],
      "reason": "Alasan singkat kenapa menu ini menyelamatkan stok"
    }
  ]
}
Berikan maksimal 3 ide menu pada "suggestions".
PROMPT;

        try {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
            $response = Http::timeout(15)->post($endpoint, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.6,
                ],
            ]);

            if (! $response->successful()) {
                Log::warning('Gemini API request failed in KitchenAiService', [
                    'status' => $response->status(),
                ]);

                return null;
            }

            $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text');
            if (! is_string($rawText) || $rawText === '') {
                return null;
            }

            $decoded = json_decode($rawText, true);
            if (! is_array($decoded) || empty($decoded['suggestions']) || ! is_array($decoded['suggestions'])) {
                return null;
            }

            $suggestions = collect($decoded['suggestions'])
                ->take(3)
                ->map(fn (array $row): array => [
                    'title' => (string) ($row['title'] ?? 'Menu Olahan Cerdas'),
                    'prep_time' => (string) ($row['prep_time'] ?? '15 Menit'),
                    'difficulty' => (string) ($row['difficulty'] ?? 'Mudah'),
                    'ingredients' => array_values(array_map('strval', (array) ($row['ingredients'] ?? []))),
                    'steps' => array_values(array_map('strval', (array) ($row['steps'] ?? []))),
                    'reason' => (string) ($row['reason'] ?? 'Memanfaatkan bahan prioritas di dapur Anda.'),
                ])
                ->values()
                ->all();

            return [
                'mode' => 'ai',
                'mode_label' => 'Gemini AI Aktif',
                'summary' => (string) ($decoded['summary'] ?? 'Rekomendasi menu diracik langsung oleh AI dari stok dapur Anda.'),
                'saved_value' => $savedValue,
                'urgent_items' => $urgentItems->pluck('name')->all(),
                'suggestions' => $suggestions,
            ];
        } catch (Throwable $e) {
            Log::warning('Gemini API exception in KitchenAiService', ['message' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Mesin analisis lokal berbasis aturan untuk menyusun menu dari stok nyata pengguna tanpa API key eksternal.
     *
     * @param  Collection<int, FoodItem>  $activeItems
     * @return array{
     *     mode: string,
     *     mode_label: string,
     *     summary: string,
     *     saved_value: float,
     *     urgent_items: array<int, string>,
     *     suggestions: array<int, array{
     *         title: string,
     *         prep_time: string,
     *         difficulty: string,
     *         ingredients: array<int, string>,
     *         steps: array<int, string>,
     *         reason: string
     *     }>
     * }
     */
    public function generateLocalPlan(Collection $activeItems, string $preference = ''): array
    {
        $usableItems = $activeItems
            ->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0)
            ->sortBy('days_remaining')
            ->values();

        if ($usableItems->isEmpty()) {
            return [
                'mode' => 'local',
                'mode_label' => 'Smart Local Engine',
                'summary' => 'Seluruh bahan aktif di dapur Anda telah melewati tanggal kedaluwarsa. Demi keamanan pangan keluarga, bersihkan bahan kedaluwarsa terlebih dahulu sebelum meracik menu.',
                'saved_value' => 0.0,
                'urgent_items' => [],
                'suggestions' => [],
            ];
        }

        $urgentItems = $usableItems
            ->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0 && $item->days_remaining <= 3)
            ->values();

        $savedValue = (float) $urgentItems->sum(fn (FoodItem $item): float => (float) ($item->purchase_price ?? 0));

        $prioritized = $urgentItems->isNotEmpty() ? $urgentItems : $usableItems->take(4);
        $suggestions = [];

        $sayur = $usableItems->first(fn (FoodItem $i): bool => str_contains(strtolower($i->category), 'sayur'));
        $protein = $usableItems->first(fn (FoodItem $i): bool => str_contains(strtolower($i->category), 'daging')
            || str_contains(strtolower($i->category), 'ikan')
            || str_contains(strtolower($i->category), 'telur')
            || str_contains(strtolower($i->category), 'protein'));
        $buah = $usableItems->first(fn (FoodItem $i): bool => str_contains(strtolower($i->category), 'buah'));
        $susu = $usableItems->first(fn (FoodItem $i): bool => str_contains(strtolower($i->category), 'susu'));

        if ($sayur && $protein) {
            $suggestions[] = [
                'title' => "Tumis {$sayur->name} & {$protein->name} Gurih",
                'prep_time' => '15 Menit',
                'difficulty' => 'Mudah',
                'ingredients' => [$sayur->name, $protein->name],
                'steps' => [
                    "Siapkan {$protein->quantity} {$protein->unit} {$protein->name} dan potong sesuai selera, lalu tumis hingga matang.",
                    "Masukkan {$sayur->quantity} {$sayur->unit} {$sayur->name} dengan bawang putih, sedikit garam, dan saus tiram.",
                    'Aduk cepat 2–3 menit di api sedang-besar agar sayuran tetap hijau dan renyah.',
                ],
                'reason' => "Menggabungkan stok {$sayur->name} ({$sayur->status_label}) dan {$protein->name} dalam satu hidangan.",
            ];
        }

        if ($buah || $susu) {
            $base = $buah ?? $susu;
            $ings = array_values(array_filter([$buah?->name, $susu?->name]));
            $suggestions[] = [
                'title' => $buah && $susu ? "Smoothie Segar {$buah->name} & {$susu->name}" : "Sajian Praktis {$base->name}",
                'prep_time' => '5 Menit',
                'difficulty' => 'Sangat Mudah',
                'ingredients' => $ings,
                'steps' => [
                    'Cuci bersih dan potong bahan utama menjadi ukuran kecil.',
                    $susu ? "Campurkan bersama {$susu->name} dingin dan es batu atau blender hingga lembut." : 'Sajikan dingin atau campurkan sedikit madu/perasan jeruk nipis.',
                    'Nikmati segera sebagai sarapan atau camilan sehat.',
                ],
                'reason' => "Menyelamatkan {$base->name} ({$base->status_label}) sebelum kualitasnya menurun.",
            ];
        }

        foreach ($prioritized as $item) {
            if (count($suggestions) >= 3) {
                break;
            }

            $alreadyIncluded = collect($suggestions)->contains(
                fn (array $s): bool => in_array($item->name, $s['ingredients'], true)
            );

            if ($alreadyIncluded) {
                continue;
            }

            $suggestions[] = $this->buildSingleItemRescueRecipe($item, $preference);
        }

        if ($preference !== '' && count($suggestions) > 1) {
            $prefLower = strtolower($preference);
            $suggestions = collect($suggestions)->sortByDesc(function (array $s) use ($prefLower): int {
                $haystack = strtolower($s['title'].' '.$s['prep_time'].' '.$s['reason']);

                return str_contains($haystack, $prefLower) ? 1 : 0;
            })->values()->all();
        }

        $urgentCount = $urgentItems->count();
        $summary = $urgentCount > 0
            ? "Terdeteksi {$urgentCount} bahan prioritas yang perlu segera diolah dalam 3 hari ke depan. Berikut racikan menu dari stok dapur Anda."
            : 'Semua stok aktif dalam kondisi aman. Berikut ide menu hemat berdasarkan bahan yang tersedia di dapur Anda.';

        return [
            'mode' => 'local',
            'mode_label' => 'Smart Local Engine',
            'summary' => $summary,
            'saved_value' => $savedValue,
            'urgent_items' => $urgentItems->pluck('name')->all(),
            'suggestions' => $suggestions,
        ];
    }

    /**
     * Buat resep penyelamatan untuk satu bahan spesifik pengguna.
     *
     * @return array{
     *     title: string,
     *     prep_time: string,
     *     difficulty: string,
     *     ingredients: array<int, string>,
     *     steps: array<int, string>,
     *     reason: string
     * }
     */
    private function buildSingleItemRescueRecipe(FoodItem $item, string $preference): array
    {
        $cat = strtolower($item->category);
        $pref = strtolower($preference);

        if (str_contains($cat, 'telur') || str_contains(strtolower($item->name), 'telur')) {
            $isBreakfast = str_contains($pref, 'sarapan') || str_contains($pref, 'cepat') || str_contains($pref, '10');

            return [
                'title' => $isBreakfast ? "Omelet Sarapan {$item->name} Praktis" : "Orak-Arik {$item->name} Bawang Gurih",
                'prep_time' => '10 Menit',
                'difficulty' => 'Sangat Mudah',
                'ingredients' => [$item->name],
                'steps' => [
                    "Kocok {$item->quantity} {$item->unit} {$item->name} (atau secukupnya) dengan sedikit garam dan merica.",
                    'Tuang ke teflon hangat, tambahkan irisan daun bawang atau sayuran yang tersedia.',
                    'Masak hingga matang merata dan sajikan selagi hangat.',
                ],
                'reason' => "Menu sarapan cepat memanfaatkan stok {$item->name} ({$item->status_label}).",
            ];
        }

        if (str_contains($cat, 'ikan') || str_contains($cat, 'daging')) {
            $title = str_contains($pref, 'kuah')
                ? "Sup Hangat {$item->name} Rempah"
                : "Panggang / Tumis {$item->name} Bumbu Bawang";

            return [
                'title' => $title,
                'prep_time' => '20 Menit',
                'difficulty' => 'Mudah',
                'ingredients' => [$item->name],
                'steps' => [
                    "Marinasi {$item->quantity} {$item->unit} {$item->name} dengan bawang putih halus, garam, dan lada selama 10 menit.",
                    'Masak di wajan anti lengket atau rebus dengan kaldu rempah hingga matang merata.',
                    'Sajikan selagi hangat bersama nasi atau lalapan.',
                ],
                'reason' => "Prioritas penyelamatan {$item->name} ({$item->status_label}) agar tidak terbuang.",
            ];
        }

        if (str_contains($cat, 'sayur')) {
            return [
                'title' => "Cah {$item->name} Bawang Putih Kilat",
                'prep_time' => '10 Menit',
                'difficulty' => 'Sangat Mudah',
                'ingredients' => [$item->name],
                'steps' => [
                    "Cuci bersih {$item->quantity} {$item->unit} {$item->name} dan tiriskan.",
                    'Tumis bawang putih cincang hingga harum, lalu masukkan bahan sayuran.',
                    'Tambahkan sedikit air, garam, dan lada, masak 2 menit lalu angkat.',
                ],
                'reason' => "Olahan tercepat untuk menghabiskan {$item->name} ({$item->status_label}).",
            ];
        }

        return [
            'title' => "Kreasi Rumahan {$item->name}",
            'prep_time' => '15 Menit',
            'difficulty' => 'Mudah',
            'ingredients' => [$item->name],
            'steps' => [
                "Siapkan {$item->quantity} {$item->unit} {$item->name} dan periksa kondisinya terlebih dahulu.",
                'Olah sesuai selera keluarga (tumis, kukus, atau campurkan ke menu sarapan).',
                'Tandai selesai diolah setelah dimasak agar tercatat di statistik penghematan.',
            ],
            'reason' => "Memanfaatkan stok {$item->name} ({$item->status_label}) di {$item->storage}.",
        ];
    }
}
