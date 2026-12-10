<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleController extends Controller
{
    /**
     * Afficher la liste des articles.
     */
    public function index(): AnonymousResourceCollection
    {
        $articles = Article::query()
            ->orderBy('name')
            ->get();

        return ArticleResource::collection($articles);
    }

    /**
     * Créer un nouvel article.
     */
    public function store(StoreArticleRequest $request): JsonResponse
    {
        $article = Article::create($request->validated());

        return (new ArticleResource($article))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Afficher un article précis.
     */
    public function show(string $article): ArticleResource
    {
        $article = Article::findOrFail($article);

        return new ArticleResource($article);
    }

    /**
     * Modifier un article.
     */
    public function update(
        UpdateArticleRequest $request,
        string $article
    ): ArticleResource {
        $article = Article::findOrFail($article);

        $article->update($request->validated());

        return new ArticleResource($article->refresh());
    }
}
