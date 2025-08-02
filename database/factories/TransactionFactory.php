<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['sale', 'purchase']);
        $subtotal = $this->faker->randomFloat(2, 50, 2000);
        $taxAmount = $subtotal * 0.1; // 10% tax
        $discountAmount = $this->faker->randomFloat(2, 0, $subtotal * 0.1); // Up to 10% discount
        $totalAmount = $subtotal + $taxAmount - $discountAmount;
        
        return [
            'transaction_number' => strtoupper($type === 'sale' ? 'SAL' : 'PUR') . '-' . $this->faker->unique()->numerify('######'),
            'type' => $type,
            'customer_id' => function () use ($type) {
                return Customer::factory()->create([
                    'type' => $type === 'sale' ? 'customer' : 'supplier',
                    'status' => 'active'
                ])->id;
            },
            'subtotal' => round($subtotal, 2),
            'tax_amount' => round($taxAmount, 2),
            'discount_amount' => round($discountAmount, 2),
            'total_amount' => round($totalAmount, 2),
            'status' => $this->faker->randomElement(['pending', 'completed', 'cancelled']),
            'transaction_date' => $this->faker->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the transaction is a sale.
     */
    public function sale(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'sale',
        ]);
    }

    /**
     * Indicate that the transaction is a purchase.
     */
    public function purchase(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'purchase',
        ]);
    }

    /**
     * Indicate that the transaction is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }
}