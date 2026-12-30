<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => ProductCategory::factory(),
            'sku' => strtoupper(fake()->unique()->bothify('PRD-####-??')),
            'name' => ucwords(fake()->words(3, true)),
            'price' => fake()->numberBetween(10, 500) * 1000,
            'stock' => fake()->numberBetween(0, 100),
            'description' => fake()->sentence(),
            'status' => 1,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 0,
        ]);
    }
}
