<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Wyświetla listę wszystkich kategorii użytkownika (Słownik)
    public function index(Request $request)
    {
        $query = Category::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $query->where('name', 'ilike', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $categories = $query->orderBy('type')->orderBy('name')->paginate(15);

        return view('categories.index', compact('categories'));
    }

    // Wyświetla formularz dodawania nowej kategorii
    public function create()
    {
        return view('categories.create');
    }

    // Zapisuje nową kategorię do bazy
    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                }),
            ],
            'type' => 'required|in:income,expense',
        ], [
            'name.unique' => 'Masz już kategorię o takiej nazwie.',
        ]);

        Category::create([
            'user_id' => Auth::id(),
            'name'    => $request->name,
            'type'    => $request->type,
        ]);

        $from = $request->input('from');

        if ($from === 'income') {
            return redirect()->route('incomes.create')->with('success', 'Kategoria dodana. Możesz kontynuować wprowadzanie przychodu.');
        } elseif ($from === 'expense') {
            return redirect()->route('expenses.create')->with('success', 'Kategoria dodana. Możesz kontynuować wprowadzanie kosztu.');
        }

        return redirect()->route('categories.index')->with('success', 'Kategoria została dodana pomyślnie!');
    }

    // Wyświetla formularz edycji istniejącej kategorii
    public function edit(Category $category)
    {
        // Gate::authorize używa CategoryPolicy::update() — spójna architektura z resztą aplikacji
        Gate::authorize('update', $category);

        return view('categories.edit', compact('category'));
    }

    // Aktualizuje istniejącą kategorię
    public function update(Request $request, Category $category)
    {
        Gate::authorize('update', $category);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                })->ignore($category->id),
            ],
            'type' => 'required|in:income,expense',
        ], [
            'name.unique' => 'Masz już kategorię o takiej nazwie.',
        ]);

        $category->update([
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategoria została zaktualizowana.');
    }

    // Usuwa kategorię (powiązane przychody/koszty zachowają się — ON DELETE SET NULL)
    public function destroy(Category $category)
    {
        Gate::authorize('delete', $category);

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategoria została usunięta.');
    }
}
