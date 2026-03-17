@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>
    <form method="POST" action="{{ route('login') }}" class="form">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}">
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>
            <input id="password" type="password" name="password">
        </div>

        <label>
            <input type="checkbox" name="remember" style="width:auto; margin-right:8px;"> Запомнить меня
        </label>

        <button type="submit">Войти</button>
    </form>
@endsection
