@extends('layouts.app_admin')
@section('title', 'Рейтинг')
@section('content')
    <h1 class="main-title">Рейтинг</h1>
    <div class="rating-summary">
        <div class="stars">
            @for ($i = 1; $i <= 5; $i++)
                <span class="star {{ $i <= round($averageRating) ? 'filled' : '' }}">★</span>
            @endfor
        </div>
        <span class="rating-number">{{ $averageRating }} / 5</span>
        <span class="text-review">(отзывов: {{ $totalReviews }})</span>
    </div>
    <div class="top-controls">
        <span>Дата отзыва:</span>
        <select id="monthSelect" class="search-input points-sort-select">
            <option value="all">Все месяцы</option>
            @php
                $months = [
                    1 => 'Январь',
                    2 => 'Февраль',
                    3 => 'Март',
                    4 => 'Апрель',
                    5 => 'Май',
                    6 => 'Июнь',
                    7 => 'Июль',
                    8 => 'Август',
                    9 => 'Сентябрь',
                    10 => 'Октябрь',
                    11 => 'Ноябрь',
                    12 => 'Декабрь',
                ];
            @endphp
            @foreach ($months as $num => $name)
                <option value="{{ $num }}">{{ $name }}</option>
            @endforeach
        </select>
    </div>

    <div class="list-container">
        @forelse ($reviews as $review)
            <div class="list-item review-item" data-category="{{ $review->created_at->month }}">
                <div class="item-info">
                    <strong>Дата отзыва: {{ $review->created_at->format('d.m.Y H:i') }}</strong>
                    <span>Оценка: <strong>{{ $review->evaluation }} ★</strong></span>
                </div>
                <div class="block-comment">
                    Комментарии:
                    <div class="comment-placeholder">
                        {{ $review->comment ?? ($review->text ?? ($review->review ?? 'Без комментария')) }}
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

    <h3 id="notFoundMsg" style="display: none; text-align: center; margin-top: 20px;">
        За выбранный месяц отзывов нет
    </h3>

    <div class="pagination" id="paginationContainer"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new CatalogManager({
                itemSelector: '.review-item',
                categorySelectSelector: '#monthSelect',
                paginationSelector: '#paginationContainer',
                notFoundSelector: '#notFoundMsg',
                itemsPerPage: 5
            });
        });
    </script>
@endsection
