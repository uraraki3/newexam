@extends('layouts.app')

@section('title', 'Мои заявки')

@section('content')
    <h1>Мои заявки</h1>
    <p><a href="{{ route('requests.create') }}">+ Создать новую заявку</a></p>

    @forelse($requests as $request)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <strong>{{ $request->service_type }}</strong>
            <p>{{ $request->description }}</p>
            <p>Бюджет: {{ number_format($request->budget, 2, ',', ' ') }} ₽</p>
            <p>Статус: {{ $request->status }}</p>
            <p><small>Создана: {{ $request->created_at->format('d.m.Y H:i') }}</small></p>
        </div>
    @empty
        <p>У вас пока нет заявок.</p>
    @endforelse
@endsection
