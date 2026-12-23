@extends('layouts.app')

@section('title', 'Новая заявка — ' . config('app.name'))

@section('content')
    <div class="card">
        <h1>Отправка заявки</h1>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Проверьте корректность заполнения формы:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('submissions.store') }}">
            @csrf

            <div class="field">
                <label for="name">Имя</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required>
            </div>

            <div class="field">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            </div>

            <div class="field">
                <label for="topic">Тема</label>
                <input id="topic" name="topic" type="text" value="{{ old('topic') }}" required>
            </div>

            <div class="field">
                <label for="message">Сообщение</label>
                <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
            </div>

            <button type="submit">Отправить</button>
        </form>
    </div>
@endsection
