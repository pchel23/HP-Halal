@extends('layouts.app')
@section('title', 'Редактирование профиля')
@section('content')
    <form class="form-wrapper" method="POST" action="{{ route('profile_edit.update') }}">
        @csrf
        @method('PUT')

        <div class="form-box">
            <div class="form-tab">РЕДАКТИРОВАНИЕ ПРОФИЛЯ</div>

            <div class="input-group">
                <label class="input-label">Ваше имя</label>
                <input type="name" name="name" class="input-field" value="{{ old('name', $profile_edit->name) }}">
                @error('name')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div class="input-group">
                <label class="input-label">Почта</label>
                <input type="email" name="email" class="input-field" value="{{ old('email', $profile_edit->email) }}">
                @error('email')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div class="input-group">
                <label class="input-label">Старый пароль (оставьте пустым, если не меняете)</label>
                <input type="password" name="password" class="input-field" autocomplete="new-password">
                @error('password')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div class="input-group">
                <label class="input-label">Введите новый пароль</label>
                <input type="password" name="password_confirmation" class="input-field" autocomplete="new-password">
            </div>

            <button type="submit" class="submit-btn">СОХРАНИТЬ</button>

            <div class="switch-link">
                <a href="{{ route('user.profile') }}">Вернуться в профиль</a>
            </div>

            <img src="{{ asset('images/shayrma.png') }}" class="form-side-image">
        </div>
    </form>
@endsection
