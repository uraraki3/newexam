@extends('layouts.app')

@section('title', 'Новая заявка')

@section('content')
    <h1>Создать заявку</h1>
    <form method="POST" action="{{ route('requests.store') }}">
        @csrf
        <label>Тип услуги</label><br>
        <input type="text" name="service_type" value="{{ old('service_type') }}"><br><br>

        <label>Описание</label><br>
        <textarea name="description" rows="4">{{ old('description') }}</textarea><br><br>

        <label>Бюджет (₽)</label><br>
        <input type="number" step="0.01" name="budget" value="{{ old('budget') }}"><br><br>

        <button type="submit">Отправить заявку</button>
    </form>
@endsection
