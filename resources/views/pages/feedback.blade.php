@extends('layouts.app')

@section('title', 'Обратная связь')

@push('styles')
<style>
    .feedback-form { max-width: 480px; display: flex; flex-direction: column; gap: 12px; }
    .feedback-form label { font-weight: 600; }
    .feedback-form input, .feedback-form textarea { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; }
    .feedback-form button { padding: 10px; background: #111827; color: #fff; border: 0; border-radius: 6px; cursor: pointer; }
    .field-error { color: #dc2626; font-size: 14px; }
    .alert-success { padding: 10px; background: #dcfce7; color: #166534; border-radius: 6px; }
</style>
@endpush

@section('content')
    <h1>Обратная связь</h1>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form class="feedback-form" method="POST" action="/pages/feedback">
        @csrf

        <label for="name">Имя</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}">
        @error('name') <div class="field-error">{{ $message }}</div> @enderror

        <label for="email">Email</label>
        <input id="email" type="text" name="email" value="{{ old('email') }}">
        @error('email') <div class="field-error">{{ $message }}</div> @enderror

        <label for="phone">Телефон</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="+375291234567">
        @error('phone') <div class="field-error">{{ $message }}</div> @enderror

        <label for="message">Сообщение</label>
        <textarea id="message" name="message" rows="4">{{ old('message') }}</textarea>
        @error('message') <div class="field-error">{{ $message }}</div> @enderror

        <label for="additional">Дополнительно</label>
        <textarea id="additional" name="additional" rows="3">{{ old('additional') }}</textarea>
        @error('additional') <div class="field-error">{{ $message }}</div> @enderror

        <button type="submit">Отправить</button>
    </form>
@endsection