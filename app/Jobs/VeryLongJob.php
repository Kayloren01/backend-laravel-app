<?php

namespace App\Jobs;

use App\Mail\NewArticleNotification;
use App\Models\Article;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Article $article)
    {
    }

    public function handle(): void
    {
        $notificationEmail = config('mail.article_notification_recipient');

        if ($notificationEmail) {
            Mail::to($notificationEmail)->send(new NewArticleNotification($this->article));
        }
    }
}
