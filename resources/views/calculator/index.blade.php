@extends('layouts.app')

@section('title', 'Калькулятор услуг')

@section('content')
    <h1>Калькулятор стоимости услуг</h1>

    <form method="GET" action="{{ route('calculator.index') }}">
        <label>Площадь (м²)</label><br>
        <input type="number" step="0.01" name="area" value="{{ request('area') }}"><br><br>

        <label>Базовая ставка (₽/м²)</label><br>
        <input type="number" step="0.01" name="rate" value="{{ request('rate') }}"><br><br>

        <label>Коэффициент сложности</label><br>
        <input type="number" step="0.1" name="complexity" value="{{ request('complexity', 1) }}"><br><br>

        <button type="submit">Рассчитать</button>
    </form>

    @if(!is_null($total))
        <h3>Итоговая стоимость: {{ number_format($total, 2, ',', ' ') }} ₽</h3>
    @endif
@endsection
