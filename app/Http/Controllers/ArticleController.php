<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::paginate(5);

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

        return view('articles.show', ['article' => $article]);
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

        return redirect()->route('articles.index');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $article->delete();

        return redirect()->route('articles.index');
    }
}
