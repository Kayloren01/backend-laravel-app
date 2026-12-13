@extends ('layouts.app')

@section ('title', 'Статьи')

@push ('styles')
    <link rel="stylesheet" href="{{ asset('css/articles/index.css') }}" />
@endpush

@section ('content')
    <div class="flexbox">
        <h1>Статьи:</h1>
        <a href="{{ route('articles.create') }}"> Создать новость </a>
    </div>
    <ol>
        @foreach ($articles as $article)
            <li>
                <h2>{{ $article->id }}. {{ $article->title }}</h2>
                <p>{{ $article->content }}</p>
                <a
                    href="{{ route('articles.edit', ['article' => $article->id]) }}"
                >
                    Редактировать
                </a>
            </li>
        @endforeach
    </ol>
    {{ $articles->links() }}
@endsection
