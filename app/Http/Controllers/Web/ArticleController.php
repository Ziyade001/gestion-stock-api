<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Afficher la liste des articles.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $articles = Article::query()
            ->withCount(['stocks', 'stockMovements', 'stockThresholds'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('sku', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('manager.articles.index', compact('articles', 'search'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        return view('manager.articles.create');
    }

    /**
     * Enregistrer un nouvel article.
     */
    public function store(StoreArticleRequest $request)
    {
        Article::create($request->validated());

        return redirect()
            ->route('manager.articles.index')
            ->with('success', 'L’article a été créé avec succès.');
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Article $article)
    {
        return view('manager.articles.edit', compact('article'));
    }

    /**
     * Modifier un article.
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        $article->update($request->validated());

        return redirect()
            ->route('manager.articles.index')
            ->with('success', 'L’article a été modifié avec succès.');
    }

    /**
     * Supprimer un article s'il n'a aucune dépendance.
     */
    public function destroy(Article $article)
    {
        $hasDependencies =
            $article->stocks()->exists()
            || $article->stockMovements()->exists()
            || $article->stockThresholds()->exists();

        if ($hasDependencies) {
            return redirect()
                ->route('manager.articles.index')
                ->with('error', 'Cet article ne peut pas être supprimé car des données de stock y sont associées.');
        }

        $article->delete();

        return redirect()
            ->route('manager.articles.index')
            ->with('success', 'L’article a été supprimé avec succès.');
    }
}