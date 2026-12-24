<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Policies\ArticlePolicy;
use App\Policies\CommentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Article::class, ArticlePolicy::class);
        Gate::policy(Comment::class, CommentPolicy::class);

        Gate::before(function ($user, string $ability) {
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });

        Gate::define('edit-comment', function ($user, Comment $comment) {
            return $user->isReader() && $user->id === $comment->user_id;
        });

        Gate::define('delete-comment', function ($user, Comment $comment) {
            return $user->isReader() && $user->id === $comment->user_id;
        });

        Gate::define('moderate-comments', function ($user) {
            return $user->isModerator();
        });
    }
}
