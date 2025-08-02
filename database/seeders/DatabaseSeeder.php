<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\FinanceEntry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create demo user
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@businesspro.com',
            'password' => Hash::make('password'),
        ]);

        // Create customers and suppliers
        $customers = Customer::factory(15)->customer()->active()->create();
        $suppliers = Customer::factory(8)->supplier()->active()->create();

        // Create products
        $products = Product::factory(25)->active()->create();
        
        // Create some low stock products
        Product::factory(5)->active()->lowStock()->create();

        // Create transactions with items
        $transactions = Transaction::factory(30)->completed()->create();
        
        foreach ($transactions as $transaction) {
            // Create 1-5 items per transaction
            $itemCount = random_int(1, 5);
            $subtotal = 0;
            
            for ($i = 0; $i < $itemCount; $i++) {
                $product = $products->random();
                $quantity = random_int(1, 5);
                $unitPrice = $transaction->type === 'sale' ? (float)$product->price : (float)$product->cost;
                $totalPrice = $quantity * $unitPrice;
                $subtotal += $totalPrice;

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                // Update product stock
                if ($transaction->type === 'sale') {
                    $product->decrement('stock_quantity', $quantity);
                } else {
                    $product->increment('stock_quantity', $quantity);
                }
            }

            // Update transaction totals
            $taxAmount = $subtotal * 0.1;
            $discountAmount = $subtotal * 0.05; // 5% discount
            $totalAmount = $subtotal + $taxAmount - $discountAmount;

            $transaction->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
            ]);

            // Create corresponding finance entry
            FinanceEntry::create([
                'type' => $transaction->type === 'sale' ? 'income' : 'expense',
                'category' => $transaction->type === 'sale' ? 'Sales Revenue' : 'Purchase Cost',
                'description' => "Transaction {$transaction->transaction_number}",
                'amount' => $totalAmount,
                'entry_date' => $transaction->transaction_date,
                'reference' => $transaction->transaction_number,
                'transaction_id' => $transaction->id,
            ]);
        }

        // Create additional standalone finance entries
        FinanceEntry::factory(20)->income()->create();
        FinanceEntry::factory(15)->expense()->create();

        $this->command->info('Database seeded with business management data!');
        $this->command->info('Demo login: demo@businesspro.com / password');
    }
}
