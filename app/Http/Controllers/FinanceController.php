<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFinanceEntryRequest;
use App\Http\Requests\UpdateFinanceEntryRequest;
use App\Models\FinanceEntry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class FinanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Check if this is a summary request
        if ($request->has('summary') || $request->get('view') === 'summary') {
            return $this->renderSummary($request);
        }

        $type = $request->get('type', 'all');
        
        $query = FinanceEntry::with('transaction');
        
        if ($type === 'income') {
            $query->income();
        } elseif ($type === 'expense') {
            $query->expenses();
        }
        
        $entries = $query->latest('entry_date')->paginate(10);
        
        // Calculate totals
        $totals = [
            'income' => FinanceEntry::income()->sum('amount'),
            'expenses' => FinanceEntry::expenses()->sum('amount'),
        ];
        $totals['balance'] = $totals['income'] - $totals['expenses'];
        
        return Inertia::render('finance/index', [
            'entries' => $entries,
            'type' => $type,
            'totals' => $totals
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $type = $request->get('type', 'income');
        
        return Inertia::render('finance/create', [
            'type' => $type
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFinanceEntryRequest $request)
    {
        $entry = FinanceEntry::create($request->validated());

        return redirect()->route('finance.show', $entry)
            ->with('success', 'Finance entry created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FinanceEntry $finance)
    {
        $finance->load('transaction');

        return Inertia::render('finance/show', [
            'entry' => $finance
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FinanceEntry $finance)
    {
        return Inertia::render('finance/edit', [
            'entry' => $finance
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFinanceEntryRequest $request, FinanceEntry $finance)
    {
        $finance->update($request->validated());

        return redirect()->route('finance.show', $finance)
            ->with('success', 'Finance entry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinanceEntry $finance)
    {
        $finance->delete();

        return redirect()->route('finance.index')
            ->with('success', 'Finance entry deleted successfully.');
    }

    /**
     * Render financial summary.
     */
    protected function renderSummary(Request $request)
    {
        $period = $request->get('period', 'month');
        $date = $request->get('date', Carbon::now()->format('Y-m'));
        
        if ($period === 'month') {
            [$year, $month] = explode('-', $date);
            $startDate = Carbon::create((int)$year, (int)$month, 1)->startOfMonth();
            $endDate = Carbon::create((int)$year, (int)$month, 1)->endOfMonth();
        } else {
            $startDate = Carbon::create((int)$date, 1, 1)->startOfYear();
            $endDate = Carbon::create((int)$date, 12, 31)->endOfYear();
        }
        
        $income = FinanceEntry::income()
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->sum('amount');
            
        $expenses = FinanceEntry::expenses()
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->sum('amount');
        
        $incomeByCategory = FinanceEntry::income()
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->get();
            
        $expensesByCategory = FinanceEntry::expenses()
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->get();

        return Inertia::render('finance/summary', [
            'period' => $period,
            'date' => $date,
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'income' => $income,
            'expenses' => $expenses,
            'balance' => $income - $expenses,
            'incomeByCategory' => $incomeByCategory,
            'expensesByCategory' => $expensesByCategory,
        ]);
    }
}