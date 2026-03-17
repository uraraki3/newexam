<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Профтекс')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="container">
    <nav class="top-nav">
        <a href="{{ route('home') }}">Главная</a>
        @auth
            <a href="{{ route('dashboard') }}">Личный кабинет</a>
            <a href="{{ route('requests.index') }}">Мои заявки</a>
            <a href="{{ route('calculator.index') }}">Калькулятор</a>
            @if(auth()->user()->is_admin)
                <a href="{{ route('admin.requests.index') }}">Админ-панель</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="inline-form">
                @csrf
                <button type="submit" class="link-button">Выход</button>
            </form>
        @else
            <a href="{{ route('login.form') }}">Вход</a>
            <a href="{{ route('register.form') }}">Регистрация</a>
        @endauth
    </nav>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <main class="page-content">
        @yield('content')
    </main>
</div>
</body>
</html>
