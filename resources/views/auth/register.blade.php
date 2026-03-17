@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Имя</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br><br>

        <label>Пароль</label><br>
        <input type="password" name="password"><br><br>

        <label>Подтверждение пароля</label><br>
        <input type="password" name="password_confirmation"><br><br>

        <button type="submit">Создать аккаунт</button>
    </form>
@endsection
