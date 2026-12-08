<?php

use App\Models\FoodUsage;
use App\Models\User;

test('guests are redirected to login when accessing csv report endpoints', function () {
    $this->get(route('reports.usage.csv'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.reports.usage.csv'))
        ->assertRedirect(route('login'));
});

test('authenticated user can export only their own usage report as utf8 csv', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    FoodUsage::create([
        'user_id' => $owner->id,
        'item_name' => 'Bayam Organik',
        'category' => 'Sayuran',
        'quantity' => '2',
        'unit' => 'ikat',
        'type' => 'consumed',
        'reason' => 'Ditumis makan malam',
        'estimated_cost' => 12000,
        'used_at' => now(),
    ]);

    FoodUsage::create([
        'user_id' => $otherUser->id,
        'item_name' => 'Rahasia Tetangga',
        'category' => 'Daging',
        'quantity' => '1',
        'unit' => 'kg',
        'type' => 'wasted',
        'reason' => 'Milik user lain',
        'estimated_cost' => 95000,
        'used_at' => now(),
    ]);

    $response = $this->actingAs($owner)->get(route('reports.usage.csv'));

    $response->assertOk()
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    expect((string) $response->headers->get('Content-Disposition'))
        ->toContain('attachment')
        ->toContain('segarin-laporan-food-waste-')
        ->toContain('.csv');

    $csv = $response->streamedContent();

    expect(str_starts_with($csv, "\xEF\xBB\xBF"))->toBeTrue()
        ->and($csv)->toContain('Tanggal,"Nama Bahan",Kategori,Jumlah,Satuan,Status,"Alasan / Catatan","Estimasi Nilai (Rp)"')
        ->and($csv)->toContain('"Bayam Organik",Sayuran,2,ikat,Diolah,"Ditumis makan malam",12000.00')
        ->and($csv)->not->toContain('Rahasia Tetangga')
        ->and($csv)->not->toContain('Milik user lain');
});

test('user csv export respects period, type, and search filters', function () {
    $user = User::factory()->create();

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Wortel Segar',
        'category' => 'Sayuran',
        'quantity' => '3',
        'unit' => 'pcs',
        'type' => 'wasted',
        'reason' => 'Busuk di kulkas',
        'estimated_cost' => 7500,
        'used_at' => now()->subDays(2),
    ]);

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Wortel Masak',
        'category' => 'Sayuran',
        'quantity' => '2',
        'unit' => 'pcs',
        'type' => 'consumed',
        'reason' => 'Sup ayam',
        'estimated_cost' => 5000,
        'used_at' => now()->subDays(2),
    ]);

    FoodUsage::create([
        'user_id' => $user->id,
        'item_name' => 'Wortel Lama',
        'category' => 'Sayuran',
        'quantity' => '1',
        'unit' => 'ikat',
        'type' => 'wasted',
        'reason' => 'Bulan lalu',
        'estimated_cost' => 4000,
        'used_at' => now()->subDays(45),
    ]);

    $response = $this->actingAs($user)->get(route('reports.usage.csv', [
        'period' => '30_days',
        'type' => 'wasted',
        'search' => 'Wortel',
    ]));

    $response->assertOk();
    $csv = $response->streamedContent();

    expect($csv)->toContain('Wortel Segar')
        ->and($csv)->toContain('Terbuang (Food Waste)')
        ->and($csv)->not->toContain('Wortel Masak')
        ->and($csv)->not->toContain('Wortel Lama');
});

test('csv export neutralizes spreadsheet formula injection payloads', function () {
    $user = User::factory()->create();

    $payloads = [
        ['=SUM(A1:A2)', "+cmd|'/C calc'!A0"],
        ['-2+3', '@SUM(1+1)'],
        ["\t=1+1", ' =HYPERLINK("http://evil.test")'],
    ];

    foreach ($payloads as [$name, $reason]) {
        FoodUsage::create([
            'user_id' => $user->id,
            'item_name' => $name,
            'category' => 'Lainnya',
            'quantity' => '1',
            'unit' => 'pcs',
            'type' => 'wasted',
            'reason' => $reason,
            'estimated_cost' => 1000,
            'used_at' => now(),
        ]);
    }

    $csv = $this->actingAs($user)->get(route('reports.usage.csv'))->streamedContent();

    expect($csv)->toContain("'=SUM(A1:A2)")
        ->and($csv)->toContain("'+cmd|'/C calc'!A0")
        ->and($csv)->toContain("'-2+3")
        ->and($csv)->toContain("'@SUM(1+1)")
        ->and($csv)->toContain("'\t=1+1")
        ->and($csv)->toContain("' =HYPERLINK");
});

test('regular users cannot export platform report while admin receives sanitized cross user csv', function () {
    $regularUser = User::factory()->create(['name' => '=malicious_user', 'email' => 'warga@segarin.id']);
    $admin = User::factory()->admin()->create();

    FoodUsage::create([
        'user_id' => $regularUser->id,
        'item_name' => 'Tempe Mendoan',
        'category' => 'Telur & Protein',
        'quantity' => '1',
        'unit' => 'papan',
        'type' => 'consumed',
        'reason' => 'Digoreng sore',
        'estimated_cost' => 6000,
        'used_at' => now(),
    ]);

    $this->actingAs($regularUser)
        ->get(route('admin.reports.usage.csv'))
        ->assertForbidden();

    $adminResponse = $this->actingAs($admin)->get(route('admin.reports.usage.csv'));

    $adminResponse->assertOk()
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    expect((string) $adminResponse->headers->get('Content-Disposition'))
        ->toContain('segarin-laporan-platform-food-waste-');

    $csv = $adminResponse->streamedContent();

    expect($csv)->toContain('Tanggal,"Nama Pengguna","Email Pengguna","Nama Bahan",Kategori,Jumlah,Satuan,Status,"Alasan / Catatan","Estimasi Nilai (Rp)"')
        ->and($csv)->toContain("'=malicious_user")
        ->and($csv)->toContain('warga@segarin.id')
        ->and($csv)->toContain('Tempe Mendoan');
});

test('statistics, history, and admin dashboard render csv export download links', function () {
    $user = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($user)
        ->get(route('statistics'))
        ->assertOk()
        ->assertSee(route('reports.usage.csv'), false)
        ->assertSee('Unduh CSV');

    $this->actingAs($user)
        ->get(route('history'))
        ->assertOk()
        ->assertSee(route('reports.usage.csv'), false)
        ->assertSee('Ekspor CSV');

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee(route('admin.reports.usage.csv'), false)
        ->assertSee('Ekspor CSV');
});
