<?php

namespace App\Livewire\User;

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
        $allTips = [
            [
                'category' => 'sayuran',
                'category_label' => 'Sayuran',
                'title' => 'Cara Menyimpan Sayuran Daun Hijau',
                'storage' => 'Kulkas Bawah / Crisper Box',
                'icon' => '🥬',
                'duration' => '5 - 7 Hari',
                'do' => 'Bungkus dengan kertas tisu dapur sebelum dimasukkan ke wadah kedap udara atau kantong ziplock berpori.',
                'dont' => 'Jangan mencuci sayuran sebelum disimpan karena kelembapan memicu pembusukan dini. Cuci sesaat sebelum dimasak.',
                'temp' => '2°C - 5°C',
            ],
            [
                'category' => 'sayuran',
                'category_label' => 'Sayuran',
                'title' => 'Sayuran Akar & Umbi (Wortel, Kentang)',
                'storage' => 'Pantry Kering / Suhu Ruang',
                'icon' => '🥕',
                'duration' => '2 - 4 Minggu',
                'do' => 'Simpan di tempat gelap, kering, dan berventilasi baik. Pisahkan kentang dan bawang merah.',
                'dont' => 'Hindari paparan sinar matahari langsung yang menyebabkan kentang menghijau dan bertunas.',
                'temp' => '15°C - 20°C',
            ],
            [
                'category' => 'buah',
                'category_label' => 'Buah-buahan',
                'title' => 'Memisahkan Buah Penghasil Etilen (Pisang, Apel)',
                'storage' => 'Meja Dapur / Suhu Ruang',
                'icon' => '🍎',
                'duration' => '3 - 7 Hari',
                'do' => 'Bungkus pangkal batang pisang dengan plastic wrap untuk memperlambat pelepasan gas etilen.',
                'dont' => 'Jangan menaruh pisang atau apel berdekatan dengan sayuran berdaun hijau atau jeruk.',
                'temp' => 'Suhu Ruang',
            ],
            [
                'category' => 'daging',
                'category_label' => 'Daging',
                'title' => 'Teknik Portioning Pembekuan Daging',
                'storage' => 'Freezer Utama (-18°C)',
                'icon' => '🥩',
                'duration' => '2 - 6 Bulan',
                'do' => 'Bagi daging segar ke porsi sekali makan menggunakan wadah terpisah sebelum dibekukan.',
                'dont' => 'Jangan membekukan kembali daging yang telah dicairkan (thawed) karena merusak tekstur dan memicu bakteri.',
                'temp' => '-18°C atau lebih dingin',
            ],
            [
                'category' => 'ikan',
                'category_label' => 'Ikan & Seafood',
                'title' => 'Menjaga Kesegaran Ikan Segar & Fillet',
                'storage' => 'Chiller Dingin atau Freezer',
                'icon' => '🐟',
                'duration' => '1 - 2 Hari (Chiller), 2 Bulan (Freezer)',
                'do' => 'Bersihkan insang dan sisik, keringkan dengan tisu, lalu simpan di atas wadah beralas es batu atau vakum.',
                'dont' => 'Jangan biarkan ikan terendam air lelehan es.',
                'temp' => '0°C - 2°C',
            ],
            [
                'category' => 'minuman',
                'category_label' => 'Minuman & Susu',
                'title' => 'Penyimpanan Susu Pasteurisasi & Jus Alami',
                'storage' => 'Rak Tengah Kulkas (Bukan Pintu)',
                'icon' => '🥛',
                'duration' => '3 - 5 Hari setelah segel dibuka',
                'do' => 'Simpan botol susu di rak tengah atau dalam kulkas yang suhunya paling stabil.',
                'dont' => 'Hindari menaruh susu di rak pintu kulkas karena sering terpapar udara hangat saat pintu dibuka.',
                'temp' => '1°C - 4°C',
            ],
            [
                'category' => 'pantry',
                'category_label' => 'Bumbu & Pantry',
                'title' => 'Bumbu Dapur, Bawang & Rempah Kering',
                'storage' => 'Wadah Kedap di Rak Dapur',
                'icon' => '🧄',
                'duration' => '1 - 3 Bulan',
                'do' => 'Gunakan toples kaca kedap udara dengan silica gel food-grade untuk rempah bubuk.',
                'dont' => 'Jangan menyimpan bawang merah dan bawang putih di dalam plastik tertutup rapat tanpa sirkulasi udara.',
                'temp' => 'Suhu Ruang Kering',
            ],
        ];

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
