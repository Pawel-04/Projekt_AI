<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Contractor;
use App\Models\Category;
use App\Http\Requests\StoreExpenseRequest;
use Illuminate\Http\Request;
use App\Services\ExpenseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ExpenseController extends Controller
{
    protected ExpenseService $expenseService;

    public function __construct(ExpenseService $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Pobieramy koszty z relacjami
        $query = $user->expenses()->with(['category', 'contractor']);

        // 1. Filtrowanie: Daty (używamy expense_date)
        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        // 2. Filtrowanie: Kategoria
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Filtrowanie: Kontrahent / Osoba fizyczna (Paragon)
        if ($request->filled('contractor_id')) {
            if ($request->contractor_id === 'none') {
                $query->whereNull('contractor_id');
            } else {
                $query->where('contractor_id', $request->contractor_id);
            }
        }

        // 4. Sortowanie (używamy expense_date)
        $sortBy = $request->input('sort_by', 'date_desc');

        if ($sortBy === 'amount_desc') {
            $query->orderBy('amount', 'desc');
        } elseif ($sortBy === 'amount_asc') {
            $query->orderBy('amount', 'asc');
        } elseif ($sortBy === 'date_asc') {
            $query->orderBy('expense_date', 'asc');
        } else {
            $query->orderBy('expense_date', 'desc');
        }

        // 5. Pobranie wyników z paginacją
        $expenses = $query->paginate(6);

        // Pobranie słowników do formularza
        $categories = Auth::user()->categories;
        $contractors = Auth::user()->contractors;

        return view('expenses.index', compact('expenses', 'categories', 'contractors'))->with('filters', $request->all());
    }

    public function create()
    {
        $contractors = Contractor::where('user_id', Auth::id())->orderBy('full_name')->get();
        // Pobieramy wyłącznie kategorie oznaczone jako KOSZT
        $categories = Category::where('user_id', Auth::id())->where('type', 'expense')->orderBy('name')->get();

        return view('expenses.create', compact('contractors', 'categories'));
    }

    public function store(StoreExpenseRequest $request)
    {
        $this->expenseService->storeExpense(Auth::id(), $request->validated());

        return redirect()->route('expenses.index')->with('success', 'Wydatki zostały dodane do ewidencji kosztów!');
    }

    public function show(Expense $expense)
    {
        Gate::authorize('view', $expense);

        $expense->load(['contractor', 'category', 'user']);

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        // Zabezpieczenie przed edycją nieswoich kosztów
        Gate::authorize('update', $expense);

        $contractors = Contractor::where('user_id', Auth::id())->orderBy('full_name')->get();
        $categories = Category::where('user_id', Auth::id())->where('type', 'expense')->orderBy('name')->get();

        return view('expenses.edit', compact('expense', 'contractors', 'categories'));
    }

    public function update(StoreExpenseRequest $request, Expense $expense)
    {
        Gate::authorize('update', $expense);

        $this->expenseService->updateExpense($expense, $request->validated());

        return redirect()->route('expenses.index')->with('success', 'Wydatek został pomyślnie zaktualizowany!');
    }

    public function destroy(Expense $expense)
    {
        Gate::authorize('delete', $expense);

        $expense->delete();
        return redirect()->route('expenses.index')
            ->with('success', 'Wydatek został usunięty.');
    }
}
