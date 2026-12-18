@extends ('layouts.app')

@section ('title', 'Форма регистрации')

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
    <h1>Регистрация</h1>

    @if ($errors->any())
        <div class="form_alert form_alert--error" role="alert" aria-live="assertive">
            <strong>Проверьте введённые данные:</strong>
            <ul class="errors_list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="reg_form">
        @csrf

        <div>
            <label for="name">Имя</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
            />
        </div>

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
            <label for="password_confirmation">Подтверждение пароля</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
            />
        </div>

        <button type="submit">Зарегистрироваться</button>
    </form>

    <p class="login_text">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
@endsection
