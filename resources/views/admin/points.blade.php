@extends('layouts.app_admin')
@section('title', 'Точки')
@section('content')
    <h1 class="main-title">Точки</h1>

    <div class="top-controls points-controls">
        <input type="text" id="searchInput" class="search-input" placeholder="Напишите адрес...">
        <select id="sortSelect" class="search-input points-sort-select">
            <option value="default">По умолчанию</option>
            <option value="rating_desc">Рейтинг: от высокого к низкому</option>
            <option value="rating_asc">Рейтинг: от низкого к высокому</option>
        </select>
    </div>

    <div class="list-container">
        @forelse($points as $point)
            @php
                $rating = $point->avg_evaluation ?? 0;
                $count = $point->reviews_count ?? 0;
            @endphp

            <div class="list-item point-item" data-name="{{ $point->address }}" data-rating="{{ $rating }}">
                <div class="item-info">
                    <strong>№ {{ $point->id }}:</strong>
                    <span>{{ $point->address }}</span>
                    <span>{{ $point->phone_admin }}</span>

                    <div class="point-rating-box">
                        @if ($count > 0)
                            <span class="rating-star">★ {{ $rating }}</span>
                            <span class="rating-count">
                                ({{ $count }} {{ trans_choice('отзыв|отзыва|отзывов', $count) }})
                            </span>
                        @else
                            <span class="rating-empty">Оценок пока нет</span>
                        @endif
                    </div>
                </div>

                <div class="item-actions">
                    @if ($count > 0)
                        <button type="button" class="btn-edit btn-reviews open-reviews-btn"
                            data-address="{{ $point->address }}" data-reviews='@json($point->reviews ?? [])'>
                            Отзывы
                        </button>
                    @endif

                    <a href="{{ route('admin.point.edit', $point->id) }}" class="btn-edit">Редактировать</a>

                    <form action="{{ route('admin.point.delete', $point->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Удалить</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="list-item">
                <div class="item-info">
                    <span>Точки еще не добавлены.</span>
                </div>
            </div>
        @endforelse
    </div>

    <h3 id="notFoundMsg" class="not-found-msg">Точка по такому адресу не найдена</h3>
    <div class="pagination" id="paginationContainer"></div>

    <a href="{{ route('form_point') }}" class="add-btn">+</a>

    <div id="reviewsModal" class="reviews-modal-overlay">
        <div class="reviews-modal-box">
            <span id="closeReviewsModal" class="reviews-modal-close">&times;</span>
            <h2 id="modalPointAddress" class="reviews-modal-title">Отзывы</h2>
            <div id="modalReviewsList" class="reviews-modal-list"></div>
        </div>
    </div>

    <script src="{{ asset('js/catalog.js') }}"></script>
    <script src="{{ asset('js/modal-point-admin.js') }}"></script>
@endsection
