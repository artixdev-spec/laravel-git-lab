@extends('layouts.app')

@section('title', 'Все заявки — ' . config('app.name'))

@section('content')
    <div class="card">
        <h1>Сохранённые заявки ({{ $submissions->count() }})</h1>

        @if ($submissions->isEmpty())
            <p>Пока нет ни одной сохранённой записи.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Имя</th>
                        <th>E-mail</th>
                        <th>Тема</th>
                        <th>Сообщение</th>
                        <th>Файл</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($submissions as $item)
                        <tr>
                            <td>{{ $item['submitted_at'] ?? '—' }}</td>
                            <td>{{ $item['name'] ?? '—' }}</td>
                            <td>{{ $item['email'] ?? '—' }}</td>
                            <td>{{ $item['topic'] ?? '—' }}</td>
                            <td>{{ $item['message'] ?? '—' }}</td>
                            <td><code>{{ $item['_file'] ?? '—' }}</code></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
