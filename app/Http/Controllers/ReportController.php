<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display daily sales report.
     */
    public function index(Request $request)
    {
        $reportType = $request->get('type', 'daily');
        
        if ($reportType === 'monthly') {
            return $this->monthlyReport($request);
        }
        
        return $this->dailyReport($request);
    }

    /**
     * Generate daily sales report.
     */
    protected function dailyReport(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        $sales = Transaction::sales()
            ->completed()
            ->whereDate('transaction_date', $date)
            ->with(['customer', 'items.product'])
            ->get();

        $summary = [
            'total_sales' => $sales->sum('total_amount'),
            'total_transactions' => $sales->count(),
            'total_items' => $sales->sum(function ($transaction) {
                return $transaction->items->sum('quantity');
            }),
        ];

        return Inertia::render('reports/daily', [
            'date' => $date,
            'sales' => $sales,
            'summary' => $summary,
        ]);
    }

    /**
     * Generate monthly sales report.
     */
    protected function monthlyReport(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        [$year, $monthNum] = explode('-', $month);
        
        $sales = Transaction::sales()
            ->completed()
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $monthNum)
            ->with(['customer', 'items.product'])
            ->get();

        $summary = [
            'total_sales' => $sales->sum('total_amount'),
            'total_transactions' => $sales->count(),
            'total_items' => $sales->sum(function ($transaction) {
                return $transaction->items->sum('quantity');
            }),
            'avg_transaction_value' => $sales->count() > 0 ? $sales->sum('total_amount') / $sales->count() : 0,
        ];

        // Group by day for chart
        $dailySales = $sales->groupBy(function ($transaction) {
            return \Carbon\Carbon::parse($transaction->transaction_date)->format('Y-m-d');
        })->map(function ($transactions) {
            return $transactions->sum('total_amount');
        });

        return Inertia::render('reports/monthly', [
            'month' => $month,
            'sales' => $sales,
            'summary' => $summary,
            'dailySales' => $dailySales,
        ]);
    }
}