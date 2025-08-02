<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\FinanceEntry;
use Inertia\Inertia;
use Carbon\Carbon;

class BusinessController extends Controller
{
    /**
     * Display the business dashboard.
     */
    public function index()
    {
        // Get dashboard statistics
        $stats = $this->getDashboardStats();
        
        // Get recent transactions
        $recentTransactions = Transaction::with(['customer', 'items.product'])
            ->latest()
            ->take(5)
            ->get();

        // Get low stock products
        $lowStockProducts = Product::lowStock()
            ->active()
            ->take(5)
            ->get();

        // Get monthly sales data for chart
        $monthlySales = $this->getMonthlySalesData();

        return Inertia::render('business/dashboard', [
            'stats' => $stats,
            'recentTransactions' => $recentTransactions,
            'lowStockProducts' => $lowStockProducts,
            'monthlySales' => $monthlySales,
        ]);
    }

    /**
     * Get dashboard statistics.
     */
    protected function getDashboardStats(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        
        return [
            'total_customers' => Customer::customers()->active()->count(),
            'total_suppliers' => Customer::suppliers()->active()->count(),
            'total_products' => Product::active()->count(),
            'low_stock_count' => Product::lowStock()->active()->count(),
            'today_sales' => Transaction::sales()
                ->completed()
                ->whereDate('transaction_date', $today)
                ->sum('total_amount'),
            'month_sales' => Transaction::sales()
                ->completed()
                ->where('transaction_date', '>=', $thisMonth)
                ->sum('total_amount'),
            'month_income' => FinanceEntry::income()
                ->where('entry_date', '>=', $thisMonth)
                ->sum('amount'),
            'month_expenses' => FinanceEntry::expenses()
                ->where('entry_date', '>=', $thisMonth)
                ->sum('amount'),
        ];
    }

    /**
     * Get monthly sales data for the last 6 months.
     */
    protected function getMonthlySalesData(): array
    {
        $months = [];
        $salesData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $sales = Transaction::sales()
                ->completed()
                ->whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->sum('total_amount');
                
            $salesData[] = (float) $sales;
        }
        
        return [
            'months' => $months,
            'sales' => $salesData,
        ];
    }
}