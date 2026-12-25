<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'articles' => Article::all(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Article::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article = Article::create($data);

        return response()->json([
            'message' => 'Статья создана.',
            'article' => $article,
        ], 201);
    }

    public function show(Article $article): JsonResponse
    {
        $article->load([
            'comments' => fn ($query) => $query
                ->with('author')
                ->where('moderation_status', 'approved')
                ->latest(),
        ]);

        return response()->json([
            'article' => $article,
        ]);
    }

    public function update(Request $request, Article $article): JsonResponse
    {
        $this->authorize('update', $article);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article->update($data);

        return response()->json([
            'message' => 'Статья обновлена.',
            'article' => $article,
        ]);
    }

    public function destroy(Article $article): JsonResponse
    {
        $this->authorize('delete', $article);

        $article->delete();

        return response()->json([
            'message' => 'Статья удалена.',
        ], 200);
    }
}
