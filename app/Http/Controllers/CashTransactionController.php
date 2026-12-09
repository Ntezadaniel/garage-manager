<?php

namespace App\Http\Controllers;

use App\Models\CashTransaction;
use App\Models\Team;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CashTransactionController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        $team = auth()->user()->currentTeam;

        $query = CashTransaction::where('team_id', $team->id)
            ->with(['user', 'workOrder'])
            ->latest('transaction_date')
            ->latest('id');

        // Filters
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->paginate(20)->withQueryString();

        // Summary calculations
        $income = CashTransaction::where('team_id', $team->id)
            ->where('type', 'income')
            ->sum('amount');
        $expenses = CashTransaction::where('team_id', $team->id)
            ->where('type', 'expense')
            ->sum('amount');
        $netCash = $income - $expenses;

        return view('cash-transactions.index', compact(
            'team',
            'transactions',
            'income',
            'expenses',
            'netCash'
        ));
    }

    public function create(): \Illuminate\View\View
    {
        $team = auth()->user()->currentTeam;

        $workOrders = WorkOrder::where('team_id', $team->id)
            ->with(['vehicle.customer'])
            ->latest()
            ->limit(20)
            ->get();

        return view('cash-transactions.create', compact('team', 'workOrders'));
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $team = auth()->user()->currentTeam;

        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', Rule::in([
                'parts_purchase', 'service_revenue', 'rent', 'utilities',
                'salaries', 'fuel', 'tools_equipment', 'insurance',
                'marketing', 'other_income', 'other_expense'
            ])],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'work_order_id' => ['nullable', 'exists:work_orders,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $transaction = CashTransaction::create([
            'team_id' => $team->id,
            'user_id' => Auth::id(),
            ...$validated,
        ]);

        return redirect()
            ->route('cash-transactions.index', $team)
            ->with('success', 'Cash transaction recorded successfully.');
    }

    public function show(CashTransaction $cashTransaction): \Illuminate\View\View
    {
        $team = auth()->user()->currentTeam;

        // Ensure the transaction belongs to the current team
        if ($cashTransaction->team_id !== $team->id) {
            abort(403);
        }

        $cashTransaction->load(['user', 'workOrder']);

        return view('cash-transactions.show', compact('team', 'cashTransaction'));
    }

    public function edit(CashTransaction $cashTransaction): \Illuminate\View\View
    {
        $team = auth()->user()->currentTeam;

        // Ensure the transaction belongs to the current team
        if ($cashTransaction->team_id !== $team->id) {
            abort(403);
        }

        $workOrders = WorkOrder::where('team_id', $team->id)
            ->with(['vehicle.customer'])
            ->latest()
            ->limit(20)
            ->get();

        return view('cash-transactions.edit', compact('team', 'cashTransaction', 'workOrders'));
    }

    public function update(Request $request, CashTransaction $cashTransaction): \Illuminate\Http\RedirectResponse
    {
        $team = auth()->user()->currentTeam;

        // Ensure the transaction belongs to the current team
        if ($cashTransaction->team_id !== $team->id) {
            abort(403);
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', Rule::in([
                'parts_purchase', 'service_revenue', 'rent', 'utilities',
                'salaries', 'fuel', 'tools_equipment', 'insurance',
                'marketing', 'other_income', 'other_expense'
            ])],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'work_order_id' => ['nullable', 'exists:work_orders,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $cashTransaction->update($validated);

        return redirect()
            ->route('cash-transactions.index', $team)
            ->with('success', 'Cash transaction updated successfully.');
    }

    public function destroy(CashTransaction $cashTransaction): \Illuminate\Http\RedirectResponse
    {
        $team = auth()->user()->currentTeam;

        // Ensure the transaction belongs to the current team
        if ($cashTransaction->team_id !== $team->id) {
            abort(403);
        }

        $cashTransaction->delete();

        return redirect()
            ->route('cash-transactions.index', $team)
            ->with('success', 'Cash transaction deleted successfully.');
    }
}