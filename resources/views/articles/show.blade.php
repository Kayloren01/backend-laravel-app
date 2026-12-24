@extends ('layouts.app')

@section ('title', $article->title)

@push ('styles')
    <link rel="stylesheet" href="{{ asset('css/articles/show.css') }}" />
@endpush

@section ('content')
    @if (session('status'))
        <p class="status-message">{{ session('status') }}</p>
    @endif

    <h1>{{ $article->title }}</h1>

    @if ($article->created_at)
        <time datetime="{{ $article->created_at->toDateString() }}">
            Опубликовано: {{ $article->created_at->format('d.m.Y в H:i') }}
        </time>
    @endif

    <div class="article_content">{{ $article->content  }}</div>

    <div class="navigation">
        <a href="{{ route('articles.index') }}">Назад к списку</a>
        @can('update', $article)
            <div class="flexbox">
                <a href="{{ route('articles.edit', $article) }}" class="edit_link">Редактировать</a>

                @can('delete', $article)
                    <form action="{{ route('articles.destroy', $article) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Удалить</button>
                    </form>
                @endcan
            </div>
        @endcan
    </div>

    <section class="comments">
        <h2>Комментарии</h2>
        @foreach ($article->comments()->with('author')->where('moderation_status', \App\Models\Comment::STATUS_APPROVED)->latest()->get() as $comment)
            <article class="comment">
                <strong>{{ $comment->author->name }}</strong>
                <p class="comment-text">{{ $comment->content }}</p>
                @canany(['update', 'delete'], $comment)
                    <div class="comment-actions">
                        @can('update', $comment)
                            <a href="{{ route('comments.edit', $comment) }}">Редактировать</a>
                        @endcan
                        @can('delete', $comment)
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Удалить</button>
                            </form>
                        @endcan
                    </div>
                @endcanany
            </article>
        @endforeach

        @auth
            @can('create', \App\Models\Comment::class)
                <form class="comment-form" action="{{ route('comments.store', $article) }}" method="POST">
                    @csrf
                    <label for="comment-content">Комментарий</label>
                    <textarea id="comment-content" name="content" required maxlength="2000">{{ old('content') }}</textarea>
                    @error('content')
                        <div>{{ $message }}</div>
                    @enderror
                    <button type="submit">Добавить комментарий</button>
                </form>
            @endcan
        @else
            <p><a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.</p>
        @endauth
    </section>
@endsection
