<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailySiteStats extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public int $articleViews,
        public int $newComments,
        public array $articleViewCounts = [],
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Статистика использования сайта за день',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.stats.daily',
        );
    }
}
