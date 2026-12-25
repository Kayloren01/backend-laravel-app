<?php

namespace App\Console\Commands;

use App\Mail\DailySiteStats;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('app:send-daily-site-stats')]
#[Description('Send daily site usage statistics to moderators')]
class SendDailySiteStats extends Command
{
    public function handle(): int
    {
        $today = now()->startOfDay();

        $views = ArticleView::where('created_at', '>=', $today)
            ->get(['url']);

        $articleViews = $views->count();
        $articleViewCounts = $views
            ->countBy('url')
            ->sortDesc()
            ->all();

        $newComments = Comment::where('created_at', '>=', $today)->count();

        $moderatorEmails = User::whereHas('role', function ($query) {
            $query->where('slug', 'moderator');
        })->pluck('email');

        if ($moderatorEmails->isEmpty()) {
            $this->warn('Moderators not found.');

            return self::FAILURE;
        }

        Mail::to($moderatorEmails->all())->send(
            new DailySiteStats($articleViews, $newComments, $articleViewCounts),
        );

        $this->info("Sent daily stats: {$articleViews} article views, {$newComments} comments.");

        return self::SUCCESS;
    }
}
