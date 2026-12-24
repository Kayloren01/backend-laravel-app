@extends ('layouts.app')

@section ('title', 'Статьи')

@push ('styles')
    <link rel="stylesheet" href="{{ asset('css/articles/index.css') }}" />
@endpush

@section ('content')
    <div class="flexbox">
        <h1>Статьи:</h1>
        @can('create', \App\Models\Article::class)
            <a href="{{ route('articles.create') }}"> Создать новость </a>
        @endcan
    </div>
    <ol>
        @foreach ($articles as $article)
            <li>
                <h2>
                    {{ $articles->firstItem() + $loop->index }}.
                    <a href="{{ route('articles.show', $article) }}">
                        {{ $article->title }}
                    </a>
                </h2>

                <p>{{ $article->content }}</p>
            </li>
        @endforeach
    </ol>
    {{ $articles->links() }}
@endsection
