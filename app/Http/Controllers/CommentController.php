<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('create', Comment::class);

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
            'moderation_status' => Comment::STATUS_PENDING,
        ]);

        return back()->with('status', 'Комментарий отправлен на модерацию.');
    }

    public function moderation(): View
    {
        $this->authorize('moderate-comments');

        $comments = Comment::with(['author', 'article'])
            ->where('moderation_status', Comment::STATUS_PENDING)
            ->latest()
            ->get();

        return view('comments.moderation', ['comments' => $comments]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $this->authorize('moderate-comments');

        $comment->update(['moderation_status' => Comment::STATUS_APPROVED]);

        return back()->with('status', 'Комментарий принят.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $this->authorize('moderate-comments');

        $comment->update(['moderation_status' => Comment::STATUS_REJECTED]);

        return back()->with('status', 'Комментарий отклонен.');
    }

    public function edit(Comment $comment): View
    {
        $this->authorize('update', $comment);

        return view('comments.edit', ['comment' => $comment]);
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $this->authorize('update', $comment);

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment->update($validated);

        return redirect()
            ->route('articles.show', $comment->article)
            ->with('status', 'Комментарий обновлен.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $article = $comment->article;
        $comment->delete();

        return redirect()
            ->route('articles.show', $article)
            ->with('status', 'Комментарий удален.');
    }
}
