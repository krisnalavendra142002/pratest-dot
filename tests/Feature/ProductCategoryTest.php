<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('category index page renders', function () {
    $this->actingAs($this->user)
        ->get(route('product-category.index'))
        ->assertOk()
        ->assertSee('Kategori Produk');
});

test('category datatable returns filtered rows with encrypted ids and ignores unsafe sort field', function () {
    $electronics = ProductCategory::factory()->create(['name' => 'Elektronik', 'status' => 1]);
    ProductCategory::factory()->create(['name' => 'Fashion', 'status' => 0]);
    Product::factory()->count(2)->create(['category_id' => $electronics->id]);

    $response = $this->actingAs($this->user)->postJson(route('product-category.datatable'), [
        'draw' => 1,
        'start' => 0,
        'length' => 10,
        'search' => ['value' => 'Elektro'],
        'status' => '1',
        'order' => [['column' => 0, 'dir' => 'asc']],
        'columns' => [['data' => 'id; DROP TABLE product_category;--']],
    ]);

    $response->assertOk()
        ->assertJsonPath('recordsTotal', 2)
        ->assertJsonPath('recordsFiltered', 1)
        ->assertJsonPath('data.0.name', 'Elektronik')
        ->assertJsonPath('data.0.products_count', 2);

    expect($response->json('data.0.encrypted_id'))->not->toBeEmpty();
});

test('user can create a product category and audit created_by is recorded', function () {
    $this->actingAs($this->user)
        ->get(route('product-category.create'))
        ->assertOk();

    $this->actingAs($this->user)
        ->post(route('product-category.store'), [
            'name' => 'Peralatan Kantor',
            'description' => 'Kebutuhan alat tulis dan kerja',
            'status' => '1',
        ])
        ->assertRedirect(route('product-category.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('product_category', [
        'name' => 'Peralatan Kantor',
        'status' => 1,
        'created_by' => $this->user->id,
    ]);
});

test('category store validates unique name', function () {
    ProductCategory::factory()->create(['name' => 'Elektronik']);

    $this->actingAs($this->user)
        ->from(route('product-category.create'))
        ->post(route('product-category.store'), [
            'name' => 'Elektronik',
            'status' => '1',
        ])
        ->assertRedirect(route('product-category.create'))
        ->assertSessionHasErrors('name');
});

test('user can update a product category using encrypted id', function () {
    $category = ProductCategory::factory()->create(['name' => 'Lama', 'status' => 1]);

    $this->actingAs($this->user)
        ->get(route('product-category.edit', $category->encrypted_id))
        ->assertOk()
        ->assertSee('Lama');

    $this->actingAs($this->user)
        ->put(route('product-category.update', $category->encrypted_id), [
            'name' => 'Baru',
            'description' => 'Sudah diperbarui',
            'status' => '0',
        ])
        ->assertRedirect(route('product-category.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('product_category', [
        'id' => $category->id,
        'name' => 'Baru',
        'status' => 0,
        'updated_by' => $this->user->id,
    ]);
});

test('invalid encrypted category id returns 404', function () {
    $this->actingAs($this->user)
        ->get(route('product-category.edit', 'invalid-encrypted-id'))
        ->assertNotFound();
});

test('category with existing products cannot be deleted', function () {
    $category = ProductCategory::factory()->create(['name' => 'Elektronik']);
    Product::factory()->create(['category_id' => $category->id]);

    $this->actingAs($this->user)
        ->deleteJson(route('product-category.destroy', $category->encrypted_id))
        ->assertOk()
        ->assertJsonPath('status', false);

    $this->assertDatabaseHas('product_category', [
        'id' => $category->id,
        'deleted_at' => null,
    ]);
});

test('empty category can be soft deleted and stamps deleted_by', function () {
    $category = ProductCategory::factory()->create(['name' => 'Kosong']);

    $this->actingAs($this->user)
        ->deleteJson(route('product-category.destroy', $category->encrypted_id))
        ->assertOk()
        ->assertJsonPath('status', true);

    $this->assertSoftDeleted('product_category', [
        'id' => $category->id,
        'deleted_by' => $this->user->id,
    ]);
});
