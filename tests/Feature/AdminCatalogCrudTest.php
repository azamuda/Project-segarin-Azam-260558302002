<?php

use App\Livewire\User\InventoryManager;
use App\Livewire\User\RecipeSuggestions;
use App\Models\CuratedRecipe;
use App\Models\FoodItem;
use App\Models\StorageTip;
use App\Models\User;
use App\Services\CatalogService;
use Livewire\Livewire;

test('admin can create, update, and delete curated recipes synced with user recipe page', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.recipes.store'), [
            'title' => 'Sup Labu Kuning Creamy',
            'category' => 'Sayuran',
            'prep_time' => '20 Menit',
            'difficulty' => 'Mudah',
            'keyword' => 'Labu',
            'ingredients' => 'Labu Kuning, Bawang Bombay',
            'description' => 'Sup hangat untuk menyelamatkan labu matang.',
            'steps' => "Tumis bawang bombay hingga harum\nMasak labu bersama kaldu hingga empuk",
        ])
        ->assertRedirect(route('admin.dashboard'));

    $recipe = CuratedRecipe::where('title', 'Sup Labu Kuning Creamy')->first();
    expect($recipe)->not->toBeNull()
        ->and($recipe->matched_ingredients)->toBe(['Labu Kuning', 'Bawang Bombay'])
        ->and($recipe->steps)->toHaveCount(2);

    $this->actingAs($user)
        ->get(route('recipes'))
        ->assertOk()
        ->assertSee('Sup Labu Kuning Creamy');

    $this->actingAs($admin)
        ->patch(route('admin.recipes.update', $recipe), [
            'title' => 'Sup Labu Kuning Panggang',
            'category' => 'Sayuran',
            'prep_time' => '25 Menit',
            'difficulty' => 'Sedang',
            'keyword' => 'Labu',
            'ingredients' => 'Labu Kuning, Bawang Putih',
            'description' => 'Versi panggang lebih gurih.',
            'steps' => "Panggang labu\nBlender dengan kaldu",
        ])
        ->assertRedirect(route('admin.dashboard'));

    $this->actingAs($user)
        ->get(route('recipes'))
        ->assertOk()
        ->assertSee('Sup Labu Kuning Panggang')
        ->assertDontSee('Sup Labu Kuning Creamy');

    $this->actingAs($admin)
        ->delete(route('admin.recipes.destroy', $recipe))
        ->assertRedirect(route('admin.dashboard'));

    expect(CuratedRecipe::find($recipe->id))->toBeNull()
        ->and(CuratedRecipe::withTrashed()->find($recipe->id))->not->toBeNull();

    session()->forget('status');

    $this->actingAs($user)
        ->get(route('recipes'))
        ->assertOk()
        ->assertDontSee('Sup Labu Kuning Panggang');
});

test('admin can create, update, and delete storage tips synced with user tips page', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.tips.store'), [
            'title' => 'Menyimpan Daun Kemangi Segar',
            'category' => 'sayuran',
            'storage' => 'Kulkas Bawah',
            'duration' => '5 Hari',
            'priority' => 'Tinggi',
            'temp' => '4°C',
            'do_guidance' => 'Balut batang dengan tisu agak lembap.',
            'dont_guidance' => 'Jangan taruh langsung dekat saluran udara beku.',
        ])
        ->assertRedirect(route('admin.dashboard'));

    $tip = StorageTip::where('title', 'Menyimpan Daun Kemangi Segar')->first();
    expect($tip)->not->toBeNull()
        ->and($tip->category_label)->toBe('Sayuran');

    $this->actingAs($user)
        ->get(route('tips'))
        ->assertOk()
        ->assertSee('Menyimpan Daun Kemangi Segar');

    $this->actingAs($admin)
        ->patch(route('admin.tips.update', $tip), [
            'title' => 'Menyimpan Daun Kemangi & Mint',
            'category' => 'sayuran',
            'storage' => 'Crisper Box',
            'duration' => '7 Hari',
            'priority' => 'Penting',
            'temp' => '3°C - 5°C',
            'do_guidance' => 'Simpan dalam wadah tertutup beralas tisu.',
            'dont_guidance' => 'Jangan dicuci sebelum disimpan.',
        ])
        ->assertRedirect(route('admin.dashboard'));

    $this->actingAs($user)
        ->get(route('tips'))
        ->assertOk()
        ->assertSee('Menyimpan Daun Kemangi &amp; Mint', false)
        ->assertDontSee('Menyimpan Daun Kemangi Segar');

    $this->actingAs($admin)
        ->delete(route('admin.tips.destroy', $tip))
        ->assertRedirect(route('admin.dashboard'));

    session()->forget('status');

    $this->actingAs($user)
        ->get(route('tips'))
        ->assertOk()
        ->assertDontSee('Menyimpan Daun Kemangi &amp; Mint', false);
});

test('regular users receive 403 forbidden on all admin catalog crud endpoints', function () {
    $user = User::factory()->create(['role' => 'user']);
    $recipe = CuratedRecipe::factory()->create();
    $tip = StorageTip::factory()->create();

    $this->actingAs($user);

    $this->post(route('admin.recipes.store'), ['title' => 'Hack'])->assertForbidden();
    $this->patch(route('admin.recipes.update', $recipe), ['title' => 'Hack'])->assertForbidden();
    $this->delete(route('admin.recipes.destroy', $recipe))->assertForbidden();

    $this->post(route('admin.tips.store'), ['title' => 'Hack'])->assertForbidden();
    $this->patch(route('admin.tips.update', $tip), ['title' => 'Hack'])->assertForbidden();
    $this->delete(route('admin.tips.destroy', $tip))->assertForbidden();
});

test('admin catalog validation rejects disallowed options and empty ingredient or step lists', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $this->post(route('admin.recipes.store'), [
        'title' => 'Resep Tidak Valid',
        'category' => 'Sayuran',
        'prep_time' => '10 Menit',
        'difficulty' => 'Mustahil',
        'ingredients' => 'Bayam',
        'description' => 'Deskripsi uji',
        'steps' => "   \n  ",
    ])->assertSessionHasErrors(['difficulty', 'steps']);

    $this->post(route('admin.recipes.store'), [
        'title' => 'Resep Bahan Kosong',
        'category' => 'Sayuran',
        'prep_time' => '10 Menit',
        'difficulty' => 'Mudah',
        'ingredients' => ' , , ',
        'description' => 'Deskripsi uji',
        'steps' => 'Tumis bahan',
    ])->assertSessionHasErrors(['ingredients']);

    $this->post(route('admin.tips.store'), [
        'title' => 'Tips Tidak Valid',
        'category' => 'elektronik',
        'storage' => 'Rak',
        'duration' => '1 Hari',
        'priority' => 'Ekstrem',
        'temp' => '0°C',
        'do_guidance' => 'Do',
        'dont_guidance' => 'Dont',
    ])->assertSessionHasErrors(['category', 'priority']);
});

test('soft deleting all recipes prevents catalog service from re-seeding defaults', function () {
    $catalog = app(CatalogService::class);
    $initial = $catalog->getRecipes();
    expect($initial)->not->toBeEmpty();

    CuratedRecipe::query()->delete();

    expect($catalog->getRecipes())->toBeEmpty()
        ->and(CuratedRecipe::withTrashed()->count())->toBe(count($initial));
});

test('recipe suggestions matches ingredients consistently with food inventory service and skips snack derivatives', function () {
    $user = User::factory()->create();

    FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Keripik Ikan Gurih',
        'category' => 'Makanan kemasan',
        'storage' => 'Rak dapur',
        'quantity' => '1',
        'unit' => 'pack',
        'expiry_date' => now()->addDays(2)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    $component = Livewire::test(RecipeSuggestions::class);
    $fishRecipe = collect($component->viewData('recipes'))
        ->firstWhere('title', 'Ikan Goreng Bumbu Kuning Kemangi');

    expect($fishRecipe)->not->toBeNull()
        ->and($fishRecipe['available_ingredients'])->not->toContain('Ikan');
});

test('inventory edit modal normalizes legacy category and storage so saving passes validation', function () {
    $user = User::factory()->create();

    $legacyItem = FoodItem::create([
        'user_id' => $user->id,
        'name' => 'Apel Fuji Lama',
        'category' => 'Buah Segar',
        'storage' => 'Gudang Luar',
        'quantity' => '4',
        'unit' => 'buah',
        'expiry_date' => now()->addDays(4)->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(InventoryManager::class)
        ->call('openEditModal', $legacyItem->id)
        ->assertSet('itemCategory', 'Buah-buahan')
        ->assertSet('itemStorage', 'Crisper Box')
        ->set('name', 'Apel Fuji Segar')
        ->call('saveItem')
        ->assertHasNoErrors();

    $legacyItem->refresh();
    expect($legacyItem->name)->toBe('Apel Fuji Segar')
        ->and($legacyItem->category)->toBe('Buah-buahan')
        ->and($legacyItem->storage)->toBe('Crisper Box');
});

test('segarin categories config covers all ten official food item categories including lainnya', function () {
    $configuredNames = collect(config('segarin.categories', []))->pluck('name')->all();

    expect($configuredNames)->toHaveCount(count(FoodItem::CATEGORIES))
        ->and($configuredNames)->toContain('Lainnya');
});
