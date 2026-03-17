@extends('layouts.app')

@section('title', 'Калькулятор услуг')

@section('content')
    <h1>Калькулятор стоимости услуг</h1>

    <form method="GET" action="{{ route('calculator.index') }}" class="form">
        <div class="form-group">
            <label for="area">Площадь (м²)</label>
            <input id="area" type="number" step="0.01" name="area" value="{{ request('area') }}">
        </div>

        <div class="form-group">
            <label for="rate">Базовая ставка (₽/м²)</label>
            <input id="rate" type="number" step="0.01" name="rate" value="{{ request('rate') }}">
        </div>

        <div class="form-group">
            <label for="complexity">Коэффициент сложности</label>
            <input id="complexity" type="number" step="0.1" name="complexity" value="{{ request('complexity', 1) }}">
        </div>

        <button type="submit">Рассчитать</button>
    </form>

    @if(!is_null($total))
        <h3>Итоговая стоимость: {{ number_format($total, 2, ',', ' ') }} ₽</h3>
    @endif
@endsection
