@extends('layouts.app')

@section('title', 'Новая заявка')

@section('content')
    <h1>Создать заявку</h1>
    <form method="POST" action="{{ route('requests.store') }}" class="form">
        @csrf

        <div class="form-group">
            <label for="service_type">Тип услуги</label>
            <input id="service_type" type="text" name="service_type" value="{{ old('service_type') }}">
        </div>

        <div class="form-group">
            <label for="description">Описание</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="budget">Бюджет (₽)</label>
            <input id="budget" type="number" step="0.01" name="budget" value="{{ old('budget') }}">
        </div>

        <button type="submit">Отправить заявку</button>
    </form>
@endsection
