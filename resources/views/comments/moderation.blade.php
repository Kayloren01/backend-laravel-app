@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Комментарии на модерации</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @forelse ($comments as $comment)
        <article>
            <p><strong>{{ $comment->author->name }}</strong></p>
            <p>Статья: {{ $comment->article->title }}</p>
            <p>{{ $comment->content }}</p>

            <div>
                <form action="{{ route('comments.approve', $comment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Принять</button>
                </form>

                <form action="{{ route('comments.reject', $comment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Отклонить</button>
                </form>
            </div>
        </article>
    @empty
        <p>Нет комментариев, ожидающих модерации.</p>
    @endforelse
@endsection
