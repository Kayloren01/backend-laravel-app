@extends ('layouts.app')

@section ('title', 'Форма регистрации')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth/signin.css') }}">
@endpush

@section ('content')
    <form
        action="/signin"
        method="POST"
        class="reg_form"
    >
        @csrf
        <label for="name">Имя</label>
        <input type="name" id="name" placeholder="Введите имя" name="name" />

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            placeholder="Введите email"
            name="email"
        />

        <label for="password">Пароль</label>
        <input
            type="password"
            id="password"
            placeholder="Введите пароль"
            name="password"
        />

        <button type="submit">Отправить</button>
    </form>
@endsection
