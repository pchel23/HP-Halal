@extends('layouts.app')
@section('title', 'Оставить отзыв')

@section('content')
<style>
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 6px;
        margin-top: 5px;
    }
    .star-rating input {
        display: none;
    }
    .star-rating label {
        font-size: 32px;
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107;
    }
    .review-textarea {
        min-height: 110px;
        resize: vertical;
        padding-top: 10px;
        font-family: inherit;
    }
</style>

<form class="form-wrapper" method="POST" action="{{ route('reviews.store', $order->id) }}">
    @csrf

    <div class="form-box">
        <div class="form-tab">ОТЗЫВ</div>

        <p style="margin-bottom: 12px; font-weight: bold;">Заказ № {{ $order->id }}</p>

        {{-- Блок со звёздочками (evaluation) --}}
        <div class="input-group">
            <label class="input-label">Ваша оценка</label>
            <div class="star-rating">
                <input type="radio" id="star5" name="evaluation" value="5" {{ old('evaluation') == 5 ? 'checked' : '' }} required>
                <label for="star5" title="5 звёзд">&#9733;</label>

                <input type="radio" id="star4" name="evaluation" value="4" {{ old('evaluation') == 4 ? 'checked' : '' }}>
                <label for="star4" title="4 звезды">&#9733;</label>

                <input type="radio" id="star3" name="evaluation" value="3" {{ old('evaluation') == 3 ? 'checked' : '' }}>
                <label for="star3" title="3 звезды">&#9733;</label>

                <input type="radio" id="star2" name="evaluation" value="2" {{ old('evaluation') == 2 ? 'checked' : '' }}>
                <label for="star2" title="2 звезды">&#9733;</label>

                <input type="radio" id="star1" name="evaluation" value="1" {{ old('evaluation') == 1 ? 'checked' : '' }}>
                <label for="star1" title="1 звезда">&#9733;</label>
            </div>
            @error('evaluation')<span style="color: red; font-size: 13px;">{{ $message }}</span>@enderror
        </div>

        {{-- Поле текста отзыва (comment) --}}
        <div class="input-group">
            <label class="input-label">Комментарий</label>
            <textarea name="comment" class="input-field review-textarea" placeholder="Расскажите, всё ли вам понравилось...">{{ old('comment') }}</textarea>
            @error('comment')<span style="color: red; font-size: 13px;">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="submit-btn">ОТПРАВИТЬ ОТЗЫВ</button>

        <div class="switch-link">
            <a href="{{ route('user.profile') }}">Вернуться в профиль</a>
        </div>

        <img src="{{ asset('images/shayrma.png') }}" class="form-side-image">
    </div>
</form>
@endsection
