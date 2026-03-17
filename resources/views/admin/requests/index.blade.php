@extends('layouts.app')

@section('title', 'Админ-панель: заявки')

@section('content')
    <h1>Админ-панель: все заявки</h1>

    @forelse($requests as $request)
        <div style="border:1px solid #999; padding:10px; margin-bottom:14px;">
            <h3>{{ $request->service_type }} — {{ $request->user->name }} ({{ $request->user->email }})</h3>
            <p>{{ $request->description }}</p>
            <p>Бюджет: {{ number_format($request->budget, 2, ',', ' ') }} ₽</p>

            <form method="POST" action="{{ route('admin.requests.status', $request) }}">
                @csrf
                @method('PATCH')
                <label>Статус:</label>
                <select name="status">
                    <option value="new" @selected($request->status === 'new')>Новая</option>
                    <option value="in_progress" @selected($request->status === 'in_progress')>В работе</option>
                    <option value="completed" @selected($request->status === 'completed')>Завершена</option>
                </select>
                <button type="submit">Сохранить</button>
            </form>

            <h4>Комментарии</h4>
            @forelse($request->comments as $comment)
                <p><strong>{{ $comment->user->name }}:</strong> {{ $comment->comment }}</p>
            @empty
                <p>Комментариев пока нет.</p>
            @endforelse

            <form method="POST" action="{{ route('admin.requests.comments', $request) }}">
                @csrf
                <textarea name="comment" rows="2" placeholder="Комментарий администратора"></textarea><br>
                <button type="submit">Добавить комментарий</button>
            </form>
        </div>
    @empty
        <p>Заявок пока нет.</p>
    @endforelse
@endsection
