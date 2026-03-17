@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br><br>

        <label>Пароль</label><br>
        <input type="password" name="password"><br><br>

        <label>
            <input type="checkbox" name="remember"> Запомнить меня
        </label><br><br>

        <button type="submit">Войти</button>
    </form>
@endsection
