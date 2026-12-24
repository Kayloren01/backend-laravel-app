@extends('layouts.app')

@section('title', 'Доступ запрещен')

@section('content')
    <h1>403 — Доступ запрещен</h1>
    <p>{{ $message ?? 'У вас нет прав для выполнения этого действия.' }}</p>
    <a href="{{ route('home') }}">На главную</a>
@endsection
