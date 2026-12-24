@extends('layouts.app')

@section('title', 'Редактировать комментарий')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/comments/edit.css') }}" />
@endpush

@section('content')
    <h1 class="comment-edit-title">Редактировать комментарий</h1>

    <form class="comment-edit-form" action="{{ route('comments.update', $comment) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="comment-edit-content">Комментарий</label>
        <textarea id="comment-edit-content" name="content" required maxlength="2000">{{ old('content', $comment->content) }}</textarea>
        @error('content')
            <div class="error">{{ $message }}</div>
        @enderror
        <button type="submit">Сохранить</button>
    </form>
@endsection
