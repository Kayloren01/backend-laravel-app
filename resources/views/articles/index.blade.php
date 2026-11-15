@extends ('layouts.app')

@section ('title', 'Статьи')

@section ('content')
    <h1>Статьи:</h1>
    <ol>
        @foreach ($articles as $article)
            <li>
                <h2>{{ $article->title }}</h2>
                <p>{{ $article->content }}</p>
            </li>
        @endforeach
    </ol>
@endsection
