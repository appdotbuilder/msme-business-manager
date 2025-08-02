<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
        $cost = $this->faker->randomFloat(2, 10, 500);
        $price = $cost * $this->faker->randomFloat(2, 1.2, 2.5); // Markup between 20% and 150%
        
        return [
            'name' => $this->faker->words(random_int(2, 4), true),
            'sku' => strtoupper($this->faker->unique()->bothify('??##??')),
            'description' => $this->faker->optional()->sentence(),
            'price' => round($price, 2),
            'cost' => round($cost, 2),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'min_stock' => $this->faker->numberBetween(5, 20),
            'unit' => $this->faker->randomElement(['pcs', 'kg', 'ltr', 'box', 'pack']),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }

    /**
     * Indicate that the product is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the product has low stock.
     */
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => $this->faker->numberBetween(0, $attributes['min_stock']),
        ]);
    }
}