@extends('layouts.app')

@section('title', 'Админ-панель: заявки')

@section('content')
    <h1>Админ-панель: все заявки</h1>

    @forelse($requests as $request)
        <div class="card">
            <h3>{{ $request->service_type }} — {{ $request->user->name }} ({{ $request->user->email }})</h3>
            <p>{{ $request->description }}</p>
            <p>Бюджет: {{ number_format($request->budget, 2, ',', ' ') }} ₽</p>

            <form method="POST" action="{{ route('admin.requests.status', $request) }}" class="form">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label for="status-{{ $request->id }}">Статус</label>
                    <select id="status-{{ $request->id }}" name="status">
                        <option value="new" @selected($request->status === 'new')>Новая</option>
                        <option value="in_progress" @selected($request->status === 'in_progress')>В работе</option>
                        <option value="completed" @selected($request->status === 'completed')>Завершена</option>
                    </select>
                </div>
                <button type="submit">Сохранить</button>
            </form>

            <h4>Комментарии</h4>
            @forelse($request->comments as $comment)
                <p><strong>{{ $comment->user->name }}:</strong> {{ $comment->comment }}</p>
            @empty
                <p>Комментариев пока нет.</p>
            @endforelse

            <form method="POST" action="{{ route('admin.requests.comments', $request) }}" class="form">
                @csrf
                <div class="form-group">
                    <label for="comment-{{ $request->id }}">Комментарий администратора</label>
                    <textarea id="comment-{{ $request->id }}" name="comment" rows="2"></textarea>
                </div>
                <button type="submit">Добавить комментарий</button>
            </form>
        </div>
    @empty
        <p>Заявок пока нет.</p>
    @endforelse
@endsection
