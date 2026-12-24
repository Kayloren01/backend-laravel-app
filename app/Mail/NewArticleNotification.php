<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewArticleNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Article $article)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Добавлена новая статья: '.$this->article->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.articles.created',
        );
    }

    public function build(): static
    {
        return $this
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Добавлена новая статья: '.$this->article->title)
            ->view('emails.articles.created');
    }
}
