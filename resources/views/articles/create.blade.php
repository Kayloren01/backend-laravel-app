@extends ('layouts.app')

@section ('title', 'Создание статьи')

@push ('styles')
    <link rel="stylesheet" href="{{ asset('css/articles/create.css') }}" />
@endpush

@section ('content')
    <h2 class="article-create-title">Создание статьи</h2>

    <form class="article-create-form" action="{{ route('articles.store') }}" method="POST">
        @csrf

        <label for="title">Заголовок</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" />

        @error ('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="content">Содержание</label>
        <textarea name="content" id="content">{{ old('content') }}</textarea>

        @error ('content')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Создать статью</button>
    </form>
@endsection
