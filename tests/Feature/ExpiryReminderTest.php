<?php

use App\Livewire\User\UserProfile;
use App\Models\FoodItem;
use App\Models\User;
use App\Notifications\ExpiryDigestNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

test('expiry reminder command sends digest to enabled users with urgent items and updates last reminded timestamp', function () {
    Notification::fake();

    $targetUser = User::factory()->create([
        'expiry_reminders_enabled' => true,
        'expiry_reminder_days' => 3,
        'last_expiry_reminded_at' => null,
    ]);

    FoodItem::create([
        'user_id' => $targetUser->id,
        'name' => 'Bayam Organik',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '2',
        'unit' => 'ikat',
        'purchase_price' => 12000,
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    FoodItem::create([
        'user_id' => $targetUser->id,
        'name' => 'Susu Segar',
        'category' => 'Susu dan produk olahan',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'liter',
        'purchase_price' => 24000,
        'expiry_date' => now()->subDay()->toDateString(),
        'status' => 'active',
    ]);

    $this->artisan('segarin:send-expiry-reminders')
        ->assertSuccessful()
        ->expectsOutputToContain('1 dikirim');

    Notification::assertSentTo($targetUser, ExpiryDigestNotification::class);
    expect($targetUser->fresh()?->last_expiry_reminded_at)->not->toBeNull();
});

test('expiry reminder command skips disabled users, safe inventories, already reminded users, and respects force and dry run flags', function () {
    Notification::fake();

    $disabledUser = User::factory()->create(['expiry_reminders_enabled' => false]);
    FoodItem::create([
        'user_id' => $disabledUser->id,
        'name' => 'Wortel',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '2',
        'unit' => 'buah',
        'expiry_date' => now()->addDay()->toDateString(),
        'status' => 'active',
    ]);

    $safeOnlyUser = User::factory()->create(['expiry_reminders_enabled' => true, 'expiry_reminder_days' => 3]);
    FoodItem::create([
        'user_id' => $safeOnlyUser->id,
        'name' => 'Beras Merah',
        'category' => 'Lainnya',
        'storage' => 'Rak dapur',
        'quantity' => '2',
        'unit' => 'kg',
        'expiry_date' => now()->addDays(20)->toDateString(),
        'status' => 'active',
    ]);

    $alreadyRemindedUser = User::factory()->create([
        'expiry_reminders_enabled' => true,
        'expiry_reminder_days' => 3,
        'last_expiry_reminded_at' => now(),
    ]);
    FoodItem::create([
        'user_id' => $alreadyRemindedUser->id,
        'name' => 'Ikan Kembung',
        'category' => 'Ikan',
        'storage' => 'Freezer',
        'quantity' => '3',
        'unit' => 'ekor',
        'expiry_date' => now()->addDay()->toDateString(),
        'status' => 'active',
    ]);

    $freshUser = User::factory()->create(['expiry_reminders_enabled' => true, 'expiry_reminder_days' => 5]);
    FoodItem::create([
        'user_id' => $freshUser->id,
        'name' => 'Tahu Putih',
        'category' => 'Telur & Protein',
        'storage' => 'Kulkas',
        'quantity' => '1',
        'unit' => 'kotak',
        'expiry_date' => now()->addDays(4)->toDateString(),
        'status' => 'active',
    ]);

    $this->artisan('segarin:send-expiry-reminders --dry-run')
        ->assertSuccessful()
        ->expectsOutputToContain('[DRY-RUN]');

    Notification::assertNothingSent();
    expect($freshUser->fresh()?->last_expiry_reminded_at)->toBeNull();

    $this->artisan('segarin:send-expiry-reminders')
        ->assertSuccessful();

    Notification::assertSentTo($freshUser, ExpiryDigestNotification::class);
    Notification::assertNotSentTo($disabledUser, ExpiryDigestNotification::class);
    Notification::assertNotSentTo($safeOnlyUser, ExpiryDigestNotification::class);
    Notification::assertNotSentTo($alreadyRemindedUser, ExpiryDigestNotification::class);

    $this->artisan('segarin:send-expiry-reminders --force')
        ->assertSuccessful();

    Notification::assertSentTo($alreadyRemindedUser, ExpiryDigestNotification::class);
});

test('user profile saves expiry reminder preferences, validates days, and rate limits manual digest sends', function () {
    Notification::fake();

    $user = User::factory()->create([
        'expiry_reminders_enabled' => true,
        'expiry_reminder_days' => 3,
    ]);

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Tomat Ceri',
        'category' => 'Buah-buahan',
        'storage' => 'Crisper Box',
        'quantity' => '250',
        'unit' => 'gram',
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    RateLimiter::clear('expiry-reminder-manual:'.$user->id);
    $this->actingAs($user);

    Livewire::test(UserProfile::class)
        ->set('expiryRemindersEnabled', false)
        ->set('expiryReminderDays', 7)
        ->call('updateReminderPreferences')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    $user->refresh();
    expect($user->expiry_reminders_enabled)->toBeFalse()
        ->and($user->expiry_reminder_days)->toBe(7);

    Livewire::test(UserProfile::class)
        ->set('expiryReminderDays', 99)
        ->call('updateReminderPreferences')
        ->assertHasErrors(['expiryReminderDays']);

    for ($i = 0; $i < 3; $i++) {
        Livewire::test(UserProfile::class)
            ->call('sendReminderNow')
            ->assertHasNoErrors();
    }

    Notification::assertSentToTimes($user, ExpiryDigestNotification::class, 3);

    Livewire::test(UserProfile::class)
        ->call('sendReminderNow')
        ->assertDispatched('notify', fn (string $name, array $params): bool => str_contains($params['message'] ?? '', 'Terlalu banyak permintaan'));

    Notification::assertSentToTimes($user, ExpiryDigestNotification::class, 3);
});

test('expiry digest notification builds indonesian email with item details and dashboard link', function () {
    $user = User::factory()->create(['name' => 'Budi Santoso']);

    $expiring = collect([
        new FoodItem([
            'name' => 'Bayam Segar',
            'quantity' => '2',
            'unit' => 'ikat',
            'purchase_price' => 10000,
            'expiry_date' => now()->addDay(),
        ]),
    ]);

    $expired = collect([
        new FoodItem([
            'name' => 'Susu UHT',
            'quantity' => '1',
            'unit' => 'liter',
            'purchase_price' => 20000,
            'expiry_date' => now()->subDay(),
        ]),
    ]);

    $notification = new ExpiryDigestNotification($expiring, $expired, 3);
    $mail = $notification->toMail($user);

    expect($mail->subject)->toContain('2 Bahan Perlu Segera Diperhatikan')
        ->and($mail->greeting)->toBe('Halo Budi Santoso,')
        ->and($mail->actionUrl)->toBe(route('dashboard'))
        ->and(implode("\n", $mail->introLines))->toContain('Bayam Segar')
        ->and(implode("\n", $mail->introLines))->toContain('Susu UHT')
        ->and(implode("\n", $mail->introLines))->toContain('Rp 30.000');
});
