@extends ('layouts.app')

@section ('title', 'Статьи')

@push ('styles')
    <link rel="stylesheet" href="{{ asset('css/articles/edit.css') }}" />
@endpush

@section ('content')
    <h1>Редактирование новости</h1>

    <form
        action="{{ route('articles.update', ['article' => $article->id]) }}"
        method="POST"
    >
        @csrf
        @method ('PUT')

        <label for="title">Заголовок</label>
        <input
            type="text"
            name="title"
            id="title"
            value="{{ old('title', $article->title) }}"
        />

        @error ('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="content">Содержание</label>
        <textarea
            name="content"
            id="content"
            >{{ old('content', $article->content) }}</textarea
        >

        @error ('content')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Сохранить изменения</button>
    </form>
@endsection
