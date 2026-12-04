@extends('layouts.app_admin')
@section('title', 'Точки')
@section('content')
@include('layouts.modal')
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

            <div class="list-item point-item {{ $point->delet ? 'is-deleted' : '' }}"
                 data-name="{{ $point->address }}"
                 data-rating="{{ $rating }}">
                <div class="item-info">
                    <strong>№ {{ $point->id }}:</strong>
                    <span>{{ $point->address }}</span>
                    <span>{{ $point->phone_admin }}</span>
                    @if($point->delet)
                        <span class="badge-deleted">(Удалена)</span>
                    @endif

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

                    @if(!$point->delet)
                        <form action="{{ route('admin.point.delete', $point->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn-delete js-open-delete-modal"
                                    data-point-address="{{ $point->address }}">
                                Удалить
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.point.restore', $point->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-restore">Восстановить</button>
                        </form>
                    @endif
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

    <!-- Модальное окно просмотра отзывов (оставлено без изменений) -->
    <div id="reviewsModal" class="reviews-modal-overlay">
        <div class="reviews-modal-box">
            <span id="closeReviewsModal" class="reviews-modal-close">&times;</span>
            <h2 id="modalPointAddress" class="reviews-modal-title">Отзывы</h2>
            <div id="modalReviewsList" class="reviews-modal-list"></div>
        </div>
    </div>

    <!-- Модальное окно подтверждения удаления -->
    <div id="deleteConfirmModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-box list-item">
            <h3 class="modal-title">ПОДТВЕРЖДЕНИЕ УДАЛЕНИЯ</h3>
            <p class="modal-text">Вы точно хотите удалить точку по адресу <strong id="modalDeletePointAddress"></strong>?</p>
            <div class="custom-modal-actions item-actions">
                <button type="button" id="cancelDeleteBtn" class="btn-edit">Отмена</button>
                <button type="button" id="confirmDeleteBtn" class="btn-delete">Удалить</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/catalog.js') }}"></script>
    <script src="{{ asset('js/modal-point-admin.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('deleteConfirmModal');
            const modalAddress = document.getElementById('modalDeletePointAddress');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');
            let formToSubmit = null;

            document.querySelectorAll('.js-open-delete-modal').forEach(button => {
                button.addEventListener('click', () => {
                    formToSubmit = button.closest('form');
                    modalAddress.textContent = `«${button.dataset.pointAddress}»`;
                    modal.style.display = 'flex';
                });
            });

            cancelBtn.addEventListener('click', () => {
                modal.style.display = 'none';
                formToSubmit = null;
            });

            confirmBtn.addEventListener('click', () => {
                if (formToSubmit) {
                    formToSubmit.submit();
                }
            });

            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.style.display = 'none';
                    formToSubmit = null;
                }
            });
        });
    </script>
@endsection

