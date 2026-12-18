@extends ('layouts.app')

@section ('title', 'Форма входа')

@push ('styles')
    <link rel="stylesheet" href="{{ asset('css/auth/signup.css') }}" />
@endpush

@section ('content')
@if (session('status'))
    <div class="form_alert form_alert--success" role="status" aria-live="polite">
        {{ session('status') }}
    </div>
@endif

<h1>Вход</h1>

    @if ($errors->any())
        <div class="form_alert form_alert--error" role="alert" aria-live="assertive">
            <strong>Не удалось выполнить вход:</strong>
            <ul class="errors_list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.authenticate') }}" class="reg_form">
        @csrf

        <div>
            <label for="email">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
            />
        </div>

        <div>
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" required />
        </div>

        <div>
            <label for="remember">
                <input id="remember" name="remember" type="checkbox" value="1" />
                Запомнить меня
            </label>
        </div>

        <button type="submit">Войти</button>
    </form>

    <p class="login_text">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
@endsection
