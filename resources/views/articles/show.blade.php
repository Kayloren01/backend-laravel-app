@extends ('layouts.app')

@section ('title', $article->title)

@push ('styles')
    <link rel="stylesheet" href="{{ asset('css/articles/show.css') }}" />
@endpush

@section ('content')
    <h1>{{ $article->title }}</h1>

    @if ($article->created_at)
        <time datetime="{{ $article->created_at->toDateString() }}">
            Опубликовано: {{ $article->created_at->format('d.m.Y в H:i') }}
        </time>
    @endif

    <div>{{ $article->content  }}</div>

    <a href="{{ route('articles.index') }}">← Назад к списку</a>
    <a href="{{ route('articles.edit', $article) }}">Редактировать</a>

    <form action="{{ route('articles.destroy', $article) }}" method="POST">
        @csrf
        @method ('DELETE')
        <button type="submit">Удалить</button>
    </form>
@endsection
