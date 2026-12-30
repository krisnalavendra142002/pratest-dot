<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('dashboard displays catalog summary and latest products', function () {
    $user = User::factory()->create();
    $category = ProductCategory::factory()->create(['name' => 'Elektronik', 'status' => 1]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Laptop Kerja',
        'price' => 5000000,
        'stock' => 4,
        'status' => 1,
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Mouse Wireless',
        'price' => 200000,
        'stock' => 20,
        'status' => 1,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('Elektronik')
        ->assertSee('Laptop Kerja')
        ->assertSee('Rp 24.000.000');
});
