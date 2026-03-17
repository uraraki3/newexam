@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
    <h1>Личный кабинет</h1>
    <p>Здравствуйте, {{ auth()->user()->name }}.</p>
    <p>Здесь вы можете управлять своими заявками и пользоваться калькулятором услуг.</p>
@endsection
