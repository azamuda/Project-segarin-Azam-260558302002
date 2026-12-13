<?php

namespace App\Services;

use App\Models\FoodItem;
use Illuminate\Support\Collection;

class LocalKitchenEngine
{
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
            ->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0 && $item->days_remaining <= FoodItem::EXPIRING_SOON_DAYS)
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
     * Mesin jawaban lokal berbasis kata kunci dan stok nyata sebagai fallback saat API tidak tersedia.
     *
     * @param  Collection<int, FoodItem>  $activeItems
     * @return array{mode: string, mode_label: string, answer: string}
     */
    public function generateLocalAnswer(string $question, Collection $activeItems): array
    {
        $q = strtolower($question);
        $safeItems = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining > FoodItem::EXPIRING_SOON_DAYS)->values();
        $urgentItems = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0 && $item->days_remaining <= FoodItem::EXPIRING_SOON_DAYS)->values();
        $expiredItems = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining < 0)->values();

        if (str_contains($q, 'nasi goreng')) {
            $egg = $activeItems->first(
                fn (FoodItem $item): bool => $item->days_remaining >= 0 && str_contains(strtolower($item->name), 'telur')
            );
            $extraNote = $egg
                ? "\n\nCatatan stok dapur Anda: tersedia {$egg->name} ({$egg->quantity} {$egg->unit}) yang bisa langsung dipakai untuk nasi goreng ini."
                : '';

            return [
                'mode' => 'local',
                'mode_label' => 'Smart Local Engine',
                'answer' => "Berikut resep Nasi Goreng Rumahan yang gurih dan wangi (untuk 2 porsi):\n\n"
                    ."Bahan utama:\n"
                    ."- 2 piring nasi putih dingin (nasi semalaman lebih pulen dan tidak lembek)\n"
                    ."- 2 butir telur ayam\n"
                    ."- 2 sdm minyak goreng atau margarin\n"
                    ."- Topping opsional: suwiran ayam, bakso, sosis, atau irisan sawi/kol\n\n"
                    ."Bumbu halus / cincang:\n"
                    ."- 4 siung bawang merah & 3 siung bawang putih\n"
                    ."- 2 buah cabai merah keriting (tambah cabai rawit jika suka pedas)\n"
                    ."- 1/2 sdt terasi bakar (opsional, bikin makin sedap)\n\n"
                    ."Bumbu pelengkap:\n"
                    ."- 2 sdm kecap manis, 1 sdm saus tiram, 1/2 sdt garam, 1/4 sdt merica, kaldu bubuk secukupnya\n\n"
                    ."Langkah memasak:\n"
                    ."1. Panaskan minyak di wajan dengan api sedang, buat orak-arik telur lalu sisihkan ke pinggir wajan.\n"
                    ."2. Tumis bumbu halus hingga harum matang dan tidak langu.\n"
                    ."3. Masukkan nasi dingin, aduk rata dengan bumbu sambil membesarkan api.\n"
                    ."4. Tambahkan kecap manis, saus tiram, garam, merica, dan kaldu bubuk. Aduk cepat dengan api besar agar beraroma smoky khas nasi goreng.\n"
                    ."5. Masukkan topping sayuran sebentar hingga layu, koreksi rasa, lalu sajikan hangat dengan irisan timun dan kerupuk.{$extraNote}",
            ];
        }

        if (str_contains($q, 'kedaluwarsa') || str_contains($q, 'basi') || str_contains($q, 'segera') || str_contains($q, 'kritis') || str_contains($q, 'prioritas')) {
            $lines = ['Berikut pantauan bahan prioritas di dapur Anda saat ini:'];

            if ($urgentItems->isNotEmpty()) {
                $lines[] = '';
                $lines[] = 'Perlu segera diolah (0-3 hari):';
                foreach ($urgentItems->take(5) as $item) {
                    $lines[] = "- {$item->name} ({$item->quantity} {$item->unit}, {$item->storage}) — {$item->status_label}";
                }
            } else {
                $lines[] = '- Tidak ada bahan yang mendekati masa kedaluwarsa dalam 3 hari ke depan.';
            }

            if ($expiredItems->isNotEmpty()) {
                $lines[] = '';
                $lines[] = 'Sudah melewati masa simpan (periksa & catat sebagai food waste):';
                foreach ($expiredItems->take(5) as $item) {
                    $lines[] = "- {$item->name} ({$item->quantity} {$item->unit}, {$item->storage}) — {$item->status_label}";
                }
            }

            return [
                'mode' => 'local',
                'mode_label' => 'Smart Local Engine',
                'answer' => implode("\n", $lines),
            ];
        }

        if (str_contains($q, 'masak') || str_contains($q, 'resep') || str_contains($q, 'menu') || str_contains($q, 'sarapan') || str_contains($q, 'makan') || str_contains($q, 'olah')) {
            $plan = $this->generateLocalPlan($activeItems, $question);

            if (empty($plan['suggestions'])) {
                return [
                    'mode' => 'local',
                    'mode_label' => 'Smart Local Engine',
                    'answer' => $plan['summary'],
                ];
            }

            $lines = [$plan['summary'], '', 'Rekomendasi menu yang bisa Anda buat:'];
            foreach ($plan['suggestions'] as $idx => $sug) {
                $num = $idx + 1;
                $ings = implode(', ', $sug['ingredients']);
                $lines[] = "{$num}. {$sug['title']} ({$sug['prep_time']} · {$sug['difficulty']})";
                $lines[] = "   Bahan: {$ings}";
                $lines[] = "   Alasan: {$sug['reason']}";
            }

            return [
                'mode' => 'local',
                'mode_label' => 'Smart Local Engine',
                'answer' => implode("\n", $lines),
            ];
        }

        if (str_contains($q, 'simpan') || str_contains($q, 'kulkas') || str_contains($q, 'freezer') || str_contains($q, 'pantry') || str_contains($q, 'awet') || str_contains($q, 'suhu')) {
            $lines = [
                'Panduan praktis menjaga kesegaran bahan dapur Anda:',
                '1. Sayuran hijau: bungkus dengan tisu dapur di Crisper Box (2-5°C) tanpa dicuci terlebih dahulu.',
                '2. Daging & ikan: bagi per porsi sekali masak dalam wadah tertutup di Freezer (-18°C).',
                '3. Susu & produk olahan: taruh di rak tengah kulkas (1-4°C), hindari rak pintu kulkas.',
                '4. Bumbu & bahan kering: gunakan toples kedap udara di pantry kering dengan sirkulasi baik.',
            ];

            return [
                'mode' => 'local',
                'mode_label' => 'Smart Local Engine',
                'answer' => implode("\n", $lines),
            ];
        }

        if (str_contains($q, 'stok') || str_contains($q, 'berapa') || str_contains($q, 'daftar') || str_contains($q, 'isi') || str_contains($q, 'inventaris')) {
            if ($activeItems->isEmpty()) {
                return [
                    'mode' => 'local',
                    'mode_label' => 'Smart Local Engine',
                    'answer' => 'Saat ini belum ada bahan aktif di inventaris dapur Anda. Tambahkan bahan melalui menu Inventaris Stok agar saya dapat membantu memantau masa simpannya.',
                ];
            }

            $lines = [
                "Ringkasan stok dapur Anda: {$activeItems->count()} bahan aktif ({$safeItems->count()} aman, {$urgentItems->count()} segera olah, {$expiredItems->count()} kedaluwarsa).",
                '',
                'Beberapa bahan teratas berdasarkan kedaluwarsa:',
            ];

            foreach ($activeItems->sortBy('days_remaining')->take(6) as $item) {
                $lines[] = "- {$item->name} ({$item->quantity} {$item->unit} di {$item->storage}) — {$item->status_label}";
            }

            return [
                'mode' => 'local',
                'mode_label' => 'Smart Local Engine',
                'answer' => implode("\n", $lines),
            ];
        }

        $summary = $activeItems->isEmpty()
            ? 'Dapur Anda saat ini belum memiliki stok aktif.'
            : "Saat ini tercatat {$activeItems->count()} bahan aktif di dapur Anda ({$urgentItems->count()} perlu segera diolah, {$expiredItems->count()} sudah kedaluwarsa).";

        return [
            'mode' => 'local',
            'mode_label' => 'Smart Local Engine',
            'answer' => "{$summary}\n\nAnda dapat menanyakan:\n- Ide menu masak dari isi kulkas hari ini\n- Bahan apa yang hampir kedaluwarsa\n- Cara menyimpan sayur, daging, atau susu agar lebih awet",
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
