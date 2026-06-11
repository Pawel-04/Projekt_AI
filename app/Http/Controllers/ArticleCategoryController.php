<?php

namespace App\Http\Controllers;

use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ArticleCategory::withCount('articles');

        if ($request->filled('search')) {
            $query->where('name', 'ilike', '%' . $request->search . '%');
        }

        $categories = $query->orderBy('name')->paginate(15);

        return view('admin.article_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.article_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        $exists = ArticleCategory::whereRaw('LOWER(name) = LOWER(?)', [$request->name])->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'Kategoria o tej nazwie już istnieje.'])->withInput();
        }

        ArticleCategory::create($request->only('name', 'description'));

        return redirect()->route('admin.article-categories.index')
            ->with('success', 'Kategoria artykułów została dodana.');
    }

    public function edit(ArticleCategory $articleCategory)
    {
        return view('admin.article_categories.edit', compact('articleCategory'));
    }

    public function update(Request $request, ArticleCategory $articleCategory)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        $exists = ArticleCategory::whereRaw('LOWER(name) = LOWER(?)', [$request->name])
            ->where('id', '!=', $articleCategory->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'Kategoria o tej nazwie już istnieje.'])->withInput();
        }

        $articleCategory->update($request->only('name', 'description'));

        return redirect()->route('admin.article-categories.index')
            ->with('success', 'Kategoria została zaktualizowana.');
    }

    public function destroy(ArticleCategory $articleCategory)
    {
        if ($articleCategory->articles()->count() > 0) {
            return back()->with('error', 'Nie można usunąć kategorii, która ma przypisane artykuły (' . $articleCategory->articles()->count() . ' szt.). Najpierw zmień kategorię tych artykułów.');
        }

        $articleCategory->delete();

        return redirect()->route('admin.article-categories.index')
            ->with('success', 'Kategoria została usunięta.');
    }
}
