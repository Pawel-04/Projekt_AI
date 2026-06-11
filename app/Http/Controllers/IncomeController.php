<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;
use App\Models\Contractor;
use App\Models\Category;
use App\Http\Requests\StoreIncomeRequest;
use App\Services\IncomeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Exception;

class IncomeController extends Controller
{
    protected IncomeService $incomeService;

    // Wstrzykiwanie zależności (Dependency Injection)
    public function __construct(IncomeService $incomeService)
    {
        $this->incomeService = $incomeService;
    }

    public function index(Request $request)
    {
        // Pobieramy przychody z relacjami (żeby nie obciążać bazy)
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = $user->incomes()->with(['category', 'contractor']);

        // 1. Filtrowanie: Daty
        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        // 2. Filtrowanie: Kategoria
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. NOWE Filtrowanie: Kontrahent
        if ($request->filled('contractor_id')) {
            if ($request->contractor_id === 'none') {
                // Jeśli wybrano "Osoba fizyczna", szukamy przychodów bez przypisanego kontrahenta
                $query->whereNull('contractor_id');
            } else {
                // Szukamy po konkretnym ID firmy
                $query->where('contractor_id', $request->contractor_id);
            }
        }

        // 4. NOWE Sortowanie
        $sortBy = $request->input('sort_by', 'date_desc'); // Domyślnie najnowsze

        if ($sortBy === 'amount_desc') {
            $query->orderBy('total_amount', 'desc'); // Od najwyższej kwoty
        } elseif ($sortBy === 'amount_asc') {
            $query->orderBy('total_amount', 'asc');  // Od najniższej kwoty
        } elseif ($sortBy === 'date_asc') {
            $query->orderBy('sale_date', 'asc'); // Od najstarszych
        } else {
            $query->orderBy('sale_date', 'desc'); // Od najnowszych (domyślnie)
        }

        // 5. Pobranie wyników z naprawioną paginacją
        $incomes = $query->paginate(6);

        // Pobranie słowników do formularza
        $categories = Auth::user()->categories;
        $contractors = Auth::user()->contractors;

        return view('income.index', compact('incomes', 'categories', 'contractors'))->with('filters', $request->all());
    }

    public function create()
    {
        // Pobieramy dane do list rozwijanych (select) w formularzu
        $contractors = Contractor::where('user_id', Auth::id())->orderBy('full_name')->get();
        $categories = Category::where('user_id', Auth::id())->where('type', 'income')->orderBy('name')->get();

        return view('income.create', compact('contractors', 'categories'));
    }

    public function store(StoreIncomeRequest $request)
    {
        $this->incomeService->storeIncome(Auth::id(), $request->validated());

        return redirect()->route('incomes.index')->with('success', 'Faktura została pomyślnie dodana do ewidencji!');
    }

    public function show(Income $income)
    {
        // Zabezpieczenie: nikt nie podejrzy obcej faktury wpisując losowe ID w URL
        Gate::authorize('view', $income);

        // Dociągamy relacje: pozycje na fakturze, kontrahenta i dane sprzedawcy
        $income->load(['items', 'contractor', 'user']);

        return view('income.show', compact('income'));
    }

    public function destroy(Income $income)
    {
        Gate::authorize('delete', $income);

        $income->delete();
        return redirect()->route('incomes.index')
            ->with('success', 'Przychód został usunięty.');
    }

    public function edit(Income $income)
    {
        // Zabezpieczenie przed edycją nieswoich danych
        Gate::authorize('update', $income);

        // Dociągamy relacje połączone z przychodem
        $income->load('items');

        $contractors = \App\Models\Contractor::where('user_id', Auth::id())->orderBy('full_name')->get();
        $categories = \App\Models\Category::where('user_id', Auth::id())->where('type', 'income')->orderBy('name')->get();

        // --- Logika dla kalkulatora w JavaScript ---
        $now = \Carbon\Carbon::parse($income->sale_date);

        $minWage    = (float) (\App\Models\SystemSetting::where('setting_key', 'min_wage')->value('setting_value') ?? 4806.00);
        $multiplier = (float) (\App\Models\SystemSetting::where('setting_key', 'income_limit_multiplier')->value('setting_value') ?? 2.25);
        $limit      = $minWage * $multiplier;

        $otherIncomesSum = Income::where('user_id', Auth::id())
            ->where('id', '!=', $income->id)
            ->whereYear('sale_date', $now->year)
            ->whereRaw('EXTRACT(QUARTER FROM sale_date) = ?', [$now->quarter])
            ->sum('total_amount');

        return view('income.edit', compact('income', 'contractors', 'categories', 'otherIncomesSum', 'limit'));
    }

    public function update(StoreIncomeRequest $request, Income $income)
    {
        // 1. Zabezpieczenie przed edycją cudzej faktury
        Gate::authorize('update', $income);

        // 2. Przekazanie zweryfikowanych danych do serwisu
        $this->incomeService->updateIncome($income, $request->validated());

        return redirect()->route('incomes.index')->with('success', 'Faktura została pomyślnie zaktualizowana!');
    }
}
