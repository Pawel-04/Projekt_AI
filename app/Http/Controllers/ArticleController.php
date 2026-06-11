<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function publicIndex(Request $request)
    {
        $query = Article::with('articleCategory')->latest();

        if ($request->filled('category')) {
            $query->where('article_category_id', $request->category);
        }

        $articles   = $query->paginate(6);
        $categories = ArticleCategory::orderBy('name')->get();

        return view('welcome', compact('articles', 'categories'));
    }

    public function publicShow(Article $article)
    {
        $article->load('articleCategory');
        return view('articles.show', compact('article'));
    }

    public function index()
    {
        $articles = Article::with('articleCategory')->latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = ArticleCategory::orderBy('name')->get();
        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'article_category_id' => 'required|exists:article_categories,id',
            'content'             => 'required|string',
            'image'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'article_category_id.required' => 'Wybierz kategorię artykułu.',
            'article_category_id.exists'   => 'Wybrana kategoria nie istnieje.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        Article::create([
            'title'               => $request->title,
            'article_category_id' => $request->article_category_id,
            'content'             => $request->content,
            'image_path'          => $imagePath,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artykuł został dodany.');
    }

    public function edit(Article $article)
    {
        $categories = ArticleCategory::orderBy('name')->get();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'article_category_id' => 'required|exists:article_categories,id',
            'content'             => 'required|string',
            'image'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'article_category_id.required' => 'Wybierz kategorię artykułu.',
            'article_category_id.exists'   => 'Wybrana kategoria nie istnieje.',
        ]);

        $imagePath = $article->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        $article->update([
            'title'               => $request->title,
            'article_category_id' => $request->article_category_id,
            'content'             => $request->content,
            'image_path'          => $imagePath,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artykuł został zaktualizowany.');
    }

    public function destroy(Article $article)
    {
        if ($article->image_path) Storage::disk('public')->delete($article->image_path);
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Artykuł został usunięty.');
    }
}
