@extends('layouts.app')
@section('title', 'Подтверждение почты')

@section('content')
    <div class="form-box">
        <div class="form-tab">Подтверждение почты</div>

        <p class="verify-info">
            Код отправлен на <strong>{{ session('pending_verification.email') }}</strong>
        </p>

        @if (session('success'))
            <div class="verify-success">{{ session('success') }}</div>
        @endif

        @error('code')
            <div class="verify-error">{{ $message }}</div>
        @enderror

        <form action="{{ route('verify.code') }}" method="POST" id="verifyForm" class="verify-form">
            @csrf
            <input type="hidden" name="code" id="fullCodeInput">

            <div class="code-inputs">
                <input type="text" class="code-input" maxlength="1" inputmode="numeric" autofocus>
                <input type="text" class="code-input" maxlength="1" inputmode="numeric">
                <input type="text" class="code-input" maxlength="1" inputmode="numeric">
                <input type="text" class="code-input" maxlength="1" inputmode="numeric">
                <input type="text" class="code-input" maxlength="1" inputmode="numeric">
            </div>

            <button type="submit" class="submit-btn">ОТПРАВИТЬ</button>
        </form>

        <form action="{{ route('verify.resend') }}" method="POST" class="resend-form">
            @csrf
            <button type="submit" class="resend-btn">
                Отправить код повторно
            </button>
        </form>

        <img src="{{ asset('images/shashlyk.png') }}" class="form-side-image" alt="Шашлык">
    </div>

    <script src="{{ asset('js/verify-code.js') }}" defer></script>
@endsection
