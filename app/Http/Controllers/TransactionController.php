<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Product;
use App\Models\FinanceEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        
        $query = Transaction::with(['customer', 'items.product']);
        
        if ($type === 'sale') {
            $query->sales();
        } elseif ($type === 'purchase') {
            $query->purchases();
        }
        
        $transactions = $query->latest()->paginate(10);
        
        return Inertia::render('transactions/index', [
            'transactions' => $transactions,
            'type' => $type
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $type = $request->get('type', 'sale');
        $customers = Customer::active()
            ->when($type === 'purchase', function ($query) {
                $query->suppliers();
            }, function ($query) {
                $query->customers();
            })
            ->get();
        $products = Product::active()->get();

        return Inertia::render('transactions/create', [
            'type' => $type,
            'customers' => $customers,
            'products' => $products
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $data = $request->validated();
            
            // Generate transaction number
            $prefix = $data['type'] === 'sale' ? 'SAL' : 'PUR';
            $data['transaction_number'] = $prefix . '-' . date('Ymd') . '-' . str_pad(
                (string)(Transaction::where('type', $data['type'])
                    ->whereDate('created_at', today())
                    ->count() + 1),
                4,
                '0',
                STR_PAD_LEFT
            );

            $transaction = Transaction::create($data);

            // Create transaction items and update stock
            foreach ($data['items'] as $item) {
                $transaction->items()->create($item);
                
                $product = Product::find($item['product_id']);
                if ($data['type'] === 'sale') {
                    $product->decrement('stock_quantity', $item['quantity']);
                } else {
                    $product->increment('stock_quantity', $item['quantity']);
                }
            }

            // Create finance entry if transaction is completed
            if ($data['status'] === 'completed') {
                FinanceEntry::create([
                    'type' => $data['type'] === 'sale' ? 'income' : 'expense',
                    'category' => $data['type'] === 'sale' ? 'Sales Revenue' : 'Purchase Cost',
                    'description' => "Transaction {$transaction->transaction_number}",
                    'amount' => $data['total_amount'],
                    'entry_date' => $data['transaction_date'],
                    'reference' => $transaction->transaction_number,
                    'transaction_id' => $transaction->id,
                ]);
            }

            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Transaction created successfully.');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'items.product', 'financeEntry']);

        return Inertia::render('transactions/show', [
            'transaction' => $transaction
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        $customers = Customer::active()
            ->when($transaction->type === 'purchase', function ($query) {
                $query->suppliers();
            }, function ($query) {
                $query->customers();
            })
            ->get();
        $products = Product::active()->get();

        $transaction->load('items.product');

        return Inertia::render('transactions/edit', [
            'transaction' => $transaction,
            'customers' => $customers,
            'products' => $products
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        return DB::transaction(function () use ($request, $transaction) {
            $data = $request->validated();
            
            // Restore stock for existing items
            foreach ($transaction->items as $item) {
                $product = Product::find($item->product_id);
                if ($transaction->type === 'sale') {
                    $product->increment('stock_quantity', $item->quantity);
                } else {
                    $product->decrement('stock_quantity', $item->quantity);
                }
            }

            // Delete existing items
            $transaction->items()->delete();

            // Update transaction
            $transaction->update($data);

            // Create new items and update stock
            foreach ($data['items'] as $item) {
                $transaction->items()->create($item);
                
                $product = Product::find($item['product_id']);
                if ($data['type'] === 'sale') {
                    $product->decrement('stock_quantity', $item['quantity']);
                } else {
                    $product->increment('stock_quantity', $item['quantity']);
                }
            }

            // Update finance entry
            if ($transaction->financeEntry) {
                $transaction->financeEntry->update([
                    'amount' => $data['total_amount'],
                    'entry_date' => $data['transaction_date'],
                ]);
            } elseif ($data['status'] === 'completed') {
                FinanceEntry::create([
                    'type' => $data['type'] === 'sale' ? 'income' : 'expense',
                    'category' => $data['type'] === 'sale' ? 'Sales Revenue' : 'Purchase Cost',
                    'description' => "Transaction {$transaction->transaction_number}",
                    'amount' => $data['total_amount'],
                    'entry_date' => $data['transaction_date'],
                    'reference' => $transaction->transaction_number,
                    'transaction_id' => $transaction->id,
                ]);
            }

            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Transaction updated successfully.');
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        return DB::transaction(function () use ($transaction) {
            // Restore stock
            foreach ($transaction->items as $item) {
                $product = Product::find($item->product_id);
                if ($transaction->type === 'sale') {
                    $product->increment('stock_quantity', $item->quantity);
                } else {
                    $product->decrement('stock_quantity', $item->quantity);
                }
            }

            // Delete finance entry
            if ($transaction->financeEntry) {
                $transaction->financeEntry->delete();
            }

            $transaction->delete();

            return redirect()->route('transactions.index')
                ->with('success', 'Transaction deleted successfully.');
        });
    }
}