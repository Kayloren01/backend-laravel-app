<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $page = max(1, (int) $request->query('page', 1));
        $cacheKey = "articles.index.page.{$page}";

        $cachedKeys = Cache::get('articles.index.keys', []);
        if (! in_array($cacheKey, $cachedKeys, true)) {
            $cachedKeys[] = $cacheKey;
            Cache::forever('articles.index.keys', $cachedKeys);
        }

        $articles = Cache::remember($cacheKey, 600, function () use ($page) {
            return Article::paginate(5, ['*'], 'page', $page);
        });

        return view('articles.index', ['articles' => $articles]);
    }

    public function create()
    {
        $this->authorize('create', Article::class);

        return view('articles.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        $article = Article::create($data);

        NewArticleEvent::dispatch($article);
        VeryLongJob::dispatch($article);

        foreach (Cache::get('articles.index.keys', []) as $cacheKey) {
            Cache::forget($cacheKey);
        }
        Cache::forget('articles.index.keys');

        $readers = User::whereHas('role', function ($query) {
            $query->where('slug', 'reader');
        })
            ->when(Auth::id(), fn ($query, $authenticatedUserId) => $query->whereKeyNot($authenticatedUserId))
            ->get();

        Notification::send($readers, new NewArticleNotification($article));

        return redirect()->route('articles.index');
    }

    public function show(Article $article)
    {
        if (Auth::check()) {
            foreach (Auth::user()->unreadNotifications as $notification) {
                if (($notification->data['article_id'] ?? null) == $article->id) {
                    $notification->markAsRead();
                }
            }
        }

        $cachedArticle = Cache::rememberForever("articles.show.{$article->id}", function () use ($article) {
            $cachedArticle = Article::findOrFail($article->id);
            $comments = $cachedArticle->comments()
                ->with('author')
                ->where('moderation_status', Comment::STATUS_APPROVED)
                ->latest()
                ->get();

            return [
                'article' => $cachedArticle,
                'comments' => $comments,
            ];
        });

        return view('articles.show', [
            'article' => $cachedArticle['article'],
            'comments' => $cachedArticle['comments'],
        ]);
    }

    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        return view('articles.edit', ['article' => $article]);
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article->update($data);
        Cache::flush();

        return redirect()->route('articles.index');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $article->delete();
        Cache::flush();

        return redirect()->route('articles.index');
    }
}
