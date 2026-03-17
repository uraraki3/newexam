<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Профтекс')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: Arial, sans-serif; max-width: 960px; margin: 0 auto; padding: 16px;">
<nav style="display:flex; gap: 12px; margin-bottom: 16px;">
    <a href="{{ route('home') }}">Главная</a>
    @auth
        <a href="{{ route('dashboard') }}">Личный кабинет</a>
        <a href="{{ route('requests.index') }}">Мои заявки</a>
        <a href="{{ route('calculator.index') }}">Калькулятор</a>
        @if(auth()->user()->is_admin)
            <a href="{{ route('admin.requests.index') }}">Админ-панель</a>
        @endif
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Выход</button>
        </form>
    @else
        <a href="{{ route('login.form') }}">Вход</a>
        <a href="{{ route('register.form') }}">Регистрация</a>
    @endauth
</nav>

@if(session('success'))
    <div style="background:#e6ffed; border:1px solid #b7ebc6; padding:8px; margin-bottom:12px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background:#ffecec; border:1px solid #ffb9b9; padding:8px; margin-bottom:12px;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@yield('content')
</body>
</html>
