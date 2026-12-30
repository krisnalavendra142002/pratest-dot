<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->category = ProductCategory::factory()->create(['name' => 'Elektronik', 'status' => 1]);
});

test('product index page renders with category filter options', function () {
    $this->actingAs($this->user)
        ->get(route('product.index'))
        ->assertOk()
        ->assertSee('Produk')
        ->assertSee('Elektronik');
});

test('product datatable filters by category and searches by category name', function () {
    $otherCategory = ProductCategory::factory()->create(['name' => 'Fashion', 'status' => 1]);

    Product::factory()->create([
        'category_id' => $this->category->id,
        'sku' => 'ELK-1001',
        'name' => 'Monitor LED 24',
        'price' => 1500000,
        'stock' => 15,
    ]);
    Product::factory()->create([
        'category_id' => $otherCategory->id,
        'sku' => 'FSH-1001',
        'name' => 'Jaket Denim',
        'price' => 350000,
        'stock' => 5,
    ]);

    $this->actingAs($this->user)->postJson(route('product.datatable'), [
        'draw' => 1,
        'start' => 0,
        'length' => 10,
        'search' => ['value' => 'Elektronik'],
        'category_id' => $this->category->id,
        'order' => [['column' => 0, 'dir' => 'asc']],
        'columns' => [['data' => 'name']],
    ])
        ->assertOk()
        ->assertJsonPath('recordsTotal', 2)
        ->assertJsonPath('recordsFiltered', 1)
        ->assertJsonPath('data.0.sku', 'ELK-1001')
        ->assertJsonPath('data.0.category_name', 'Elektronik')
        ->assertJsonPath('data.0.price_formatted', 'Rp 1.500.000');
});

test('user can create a product with masked price and uppercase sku', function () {
    $this->actingAs($this->user)
        ->get(route('product.create'))
        ->assertOk();

    $this->actingAs($this->user)
        ->post(route('product.store'), [
            'category_id' => $this->category->id,
            'sku' => 'elk-9999',
            'name' => 'Headset Bluetooth',
            'price' => '250.000',
            'stock' => '12',
            'description' => 'Suara jernih',
            'status' => '1',
        ])
        ->assertRedirect(route('product.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('product', [
        'category_id' => $this->category->id,
        'sku' => 'ELK-9999',
        'name' => 'Headset Bluetooth',
        'price' => 250000,
        'stock' => 12,
        'status' => 1,
        'created_by' => $this->user->id,
    ]);
});

test('product store rejects duplicate sku and nonexistent category', function () {
    Product::factory()->create([
        'category_id' => $this->category->id,
        'sku' => 'DUP-0001',
    ]);

    $this->actingAs($this->user)
        ->from(route('product.create'))
        ->post(route('product.store'), [
            'category_id' => 99999,
            'sku' => 'DUP-0001',
            'name' => 'Produk Gagal',
            'price' => '10.000',
            'stock' => '5',
            'status' => '1',
        ])
        ->assertRedirect(route('product.create'))
        ->assertSessionHasErrors('category_id');

    $this->actingAs($this->user)
        ->from(route('product.create'))
        ->post(route('product.store'), [
            'category_id' => $this->category->id,
            'sku' => 'DUP-0001',
            'name' => 'Produk Gagal',
            'price' => '10.000',
            'stock' => '5',
            'status' => '1',
        ])
        ->assertRedirect(route('product.create'))
        ->assertSessionHasErrors('sku');
});

test('user can update a product while keeping its own sku', function () {
    $product = Product::factory()->create([
        'category_id' => $this->category->id,
        'sku' => 'ELK-2001',
        'name' => 'Speaker Mini',
        'price' => 150000,
        'stock' => 10,
        'status' => 1,
    ]);

    $this->actingAs($this->user)
        ->get(route('product.edit', $product->encrypted_id))
        ->assertOk()
        ->assertSee('Speaker Mini');

    $this->actingAs($this->user)
        ->put(route('product.update', $product->encrypted_id), [
            'category_id' => $this->category->id,
            'sku' => 'ELK-2001',
            'name' => 'Speaker Mini Pro',
            'price' => '199.000',
            'stock' => '7',
            'description' => 'Versi terbaru',
            'status' => '0',
        ])
        ->assertRedirect(route('product.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('product', [
        'id' => $product->id,
        'sku' => 'ELK-2001',
        'name' => 'Speaker Mini Pro',
        'price' => 199000,
        'stock' => 7,
        'status' => 0,
        'updated_by' => $this->user->id,
    ]);
});

test('invalid encrypted product id returns 404', function () {
    $this->actingAs($this->user)
        ->get(route('product.edit', 'not-valid'))
        ->assertNotFound();
});

test('user can soft delete a product and deleted_by is stamped', function () {
    $product = Product::factory()->create([
        'category_id' => $this->category->id,
    ]);

    $this->actingAs($this->user)
        ->deleteJson(route('product.destroy', $product->encrypted_id))
        ->assertOk()
        ->assertJsonPath('status', true);

    $this->assertSoftDeleted('product', [
        'id' => $product->id,
        'deleted_by' => $this->user->id,
    ]);
});
