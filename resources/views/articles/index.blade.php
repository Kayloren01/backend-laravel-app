@extends ('layouts.app')

@section ('title', 'Статьи')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/articles/index.css') }}">
@endpush

@section ('content')
    <h1>Статьи:</h1>
    <ol>
        @foreach ($articles as $article)
            <li>
                
                <h2>{{ $article->id }}. {{ $article->title }}</h2>
                <p>{{ $article->content }}</p>
            </li>
        @endforeach
    </ol>
    {{ $articles->links() }}
@endsection
