<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FinanceEntry>
 */
class FinanceEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['income', 'expense']);
        
        $incomeCategories = ['Sales Revenue', 'Service Income', 'Interest Income', 'Other Income'];
        $expenseCategories = ['Purchase Cost', 'Office Rent', 'Utilities', 'Marketing', 'Salaries', 'Transportation', 'Office Supplies'];
        
        return [
            'type' => $type,
            'category' => $type === 'income' 
                ? $this->faker->randomElement($incomeCategories)
                : $this->faker->randomElement($expenseCategories),
            'description' => $this->faker->sentence(),
            'amount' => $this->faker->randomFloat(2, 10, 1000),
            'entry_date' => $this->faker->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'reference' => $this->faker->optional()->bothify('REF-####'),
            'transaction_id' => null,
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the entry is income.
     */
    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'income',
            'category' => $this->faker->randomElement(['Sales Revenue', 'Service Income', 'Interest Income', 'Other Income']),
        ]);
    }

    /**
     * Indicate that the entry is expense.
     */
    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'expense',
            'category' => $this->faker->randomElement(['Purchase Cost', 'Office Rent', 'Utilities', 'Marketing', 'Salaries', 'Transportation', 'Office Supplies']),
        ]);
    }
}