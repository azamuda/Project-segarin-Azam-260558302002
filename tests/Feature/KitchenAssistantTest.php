<?php

use App\Livewire\User\KitchenAssistant;
use App\Models\FoodItem;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

test('guests are redirected to login when accessing kitchen assistant', function () {
    $response = $this->get('/assistant');

    $response->assertRedirect(route('login'));
});

test('authenticated user can view kitchen assistant page', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->get(route('assistant'));
    $response->assertStatus(200)
        ->assertSee('Tanya Asisten Dapur AI')
        ->assertSee('Pertanyaan Cepat');
});

test('kitchen assistant answers user question using gemini api when configured', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Bayam Organik',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '2',
        'unit' => 'ikat',
        'expiry_date' => now()->addDay()->toDateString(),
        'status' => 'active',
    ]);

    config()->set('services.gemini.key', 'test-gemini-key');
    config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => 'Anda dapat membuat Tumis Bayam Organik Bawang Putih dalam 10 menit.',
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Bayam di kulkas cocoknya dimasak apa?')
        ->call('ask')
        ->assertHasNoErrors()
        ->assertSet('question', '')
        ->assertSee('Bayam di kulkas cocoknya dimasak apa?')
        ->assertSee('Anda dapat membuat Tumis Bayam Organik Bawang Putih dalam 10 menit.')
        ->assertSee('Gemini AI Aktif');

    Http::assertSentCount(1);
});

test('kitchen assistant falls back to smart local engine when gemini api fails', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Tomat Ceri',
        'category' => 'Buah-buahan',
        'storage' => 'Crisper Box',
        'quantity' => '300',
        'unit' => 'gram',
        'expiry_date' => now()->addDay()->toDateString(),
        'status' => 'active',
    ]);

    config()->set('services.gemini.key', 'test-gemini-key');
    config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([], 500),
    ]);

    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Bahan apa saja yang hampir kedaluwarsa?')
        ->call('ask')
        ->assertHasNoErrors()
        ->assertSee('Tomat Ceri')
        ->assertSee('Smart Local Engine');
});

test('kitchen assistant falls back to smart local engine when gemini api key is missing', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Wortel Segar',
        'category' => 'Sayuran',
        'storage' => 'Crisper Box',
        'quantity' => '4',
        'unit' => 'buah',
        'expiry_date' => now()->addDays(5)->toDateString(),
        'status' => 'active',
    ]);

    config()->set('services.gemini.key', null);

    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Ada stok apa saja di dapur?')
        ->call('ask')
        ->assertHasNoErrors()
        ->assertSee('Wortel Segar')
        ->assertSee('Smart Local Engine');
});

test('kitchen assistant validates empty question', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->set('question', '')
        ->call('ask')
        ->assertHasErrors(['question' => 'required']);
});

test('kitchen assistant quick prompt submits question and clear chat resets conversation', function () {
    $user = User::factory()->create();
    config()->set('services.gemini.key', null);

    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->call('askQuickPrompt', 'Bagaimana cara menyimpan sayuran agar awet?')
        ->assertSee('Bagaimana cara menyimpan sayuran agar awet?')
        ->assertSee('Crisper Box')
        ->call('clearChat')
        ->assertDispatched('notify')
        ->assertDontSee('Bagaimana cara menyimpan sayuran agar awet?');
});

test('kitchen assistant answers general culinary recipe questions via gemini api even without matching stock', function () {
    $user = User::factory()->create();

    config()->set('services.gemini.key', 'test-gemini-key');
    config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => 'Resep Nasi Goreng Spesial: gunakan nasi putih dingin, bawang putih, bawang merah, kecap manis, dan telur orak-arik.',
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Apa resep yang enak untuk memasak nasi goreng?')
        ->call('ask')
        ->assertHasNoErrors()
        ->assertSee('Resep Nasi Goreng Spesial: gunakan nasi putih dingin, bawang putih, bawang merah, kecap manis, dan telur orak-arik.')
        ->assertSee('Gemini AI Aktif');

    Http::assertSent(fn ($request) => str_contains((string) $request->body(), 'Apa resep yang enak untuk memasak nasi goreng?'));
});

test('kitchen assistant offline fallback provides relevant nasi goreng recipe when asked', function () {
    $user = User::factory()->create();
    config()->set('services.gemini.key', null);

    $this->actingAs($user);

    Livewire::test(KitchenAssistant::class)
        ->set('question', 'Apa resep yang enak untuk memasak nasi goreng?')
        ->call('ask')
        ->assertHasNoErrors()
        ->assertSee('Nasi Goreng Rumahan')
        ->assertSee('nasi putih dingin')
        ->assertSee('Smart Local Engine');
});
