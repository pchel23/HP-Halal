@extends('layouts.app_admin')
@section('title', 'Поступившие заказы')
@section('content')
  <style>
        .star {
            color: #ccc;
            font-size: 28px;
        }
        .star.filled {
            color: #ffc107;
        }
        .rating-summary {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }
        .rating-number {
            font-size: 22px;
            font-weight: bold;
        }
    </style>
  <h1 class="main-title">Рейтинг</h1>

        <div class="rating-summary">
            <div class="stars">
                @for ($i = 1; $i <= 5; $i++)
                    <span class="star {{ $i <= round($averageRating) ? 'filled' : '' }}">★</span>
                @endfor
            </div>
            <span class="rating-number">{{ $averageRating }} / 5</span>
            <span style="color: #666;">(отзывов: {{ $totalReviews }})</span>
        </div>

        <form method="GET" action="{{ route('worker.rating') }}" class="filter-form">
            <span>Дата отзыва</span>
            <select name="month" onchange="this.form.submit()">
                <option value="">Все месяцы</option>
                @php
                    $months = [
                        1 => 'Январь', 2 => 'Февраль', 3 => 'Март', 4 => 'Апрель',
                        5 => 'Май', 6 => 'Июнь', 7 => 'Июль', 8 => 'Август',
                        9 => 'Сентябрь', 10 => 'Октябрь', 11 => 'Ноябрь', 12 => 'Декабрь'
                    ];
                @endphp
                @foreach ($months as $num => $name)
                    <option value="{{ $num }}" {{ request('month') == $num ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
        </form>
        <div class="list-container">
            @forelse ($reviews as $review)
                <div class="list-item">
                    <div class="item-info">
                        <strong>Дата отзыва: {{ $review->created_at->format('d.m.Y H:i') }}</strong>
                        <span>Оценка: <strong>{{ $review->evaluation }} ★</strong></span>
                    </div>
                    <div class="block-comment">
                        Комментарии:
                        <div class="comment-placeholder">
                            {{ $review->comment ?? $review->text ?? $review->review ?? 'Без комментария' }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="list-item">
                    <div class="item-info">
                        <strong>Отзывов пока нет</strong>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($reviews->hasPages())
            <div class="pagination">
                {{ $reviews->links() }}
            </div>
        @endif
@endsection
