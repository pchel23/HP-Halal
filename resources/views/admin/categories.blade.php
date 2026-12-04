@extends('layouts.app_admin')
@section('title', 'Категории')
@section('content')
@include('layouts.modal')
    <h1 class="main-title">КАТЕГОРИИ</h1>
    <div class="top-controls">
        <input type="text" id="searchInput" class="search-input" placeholder="Напишите название...">
    </div>
    <div class="list-container">
        @forelse($categories as $category)
            <div class="list-item category-item {{ $category->delet ? 'is-deleted' : '' }}" data-name="{{ $category->id }} {{ $category->category_name }}">
                <div class="item-info">
                    <strong>№ {{ $category->id }}:</strong>
                    <span>{{ $category->category_name }}</span>
                    @if($category->delet)
                        <span class="badge-deleted">(Удалена)</span>
                    @endif
                </div>
                <div class="item-actions">
                    <a href="{{ route('admin.category.edit', $category->id) }}" class="btn-edit">Редактировать</a>

                    @if(!$category->delet)
                        <form action="{{ route('admin.category.delete', $category->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn-delete js-open-delete-modal"
                                    data-category-name="{{ $category->category_name }}">
                                Удалить
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.category.restore', $category->id) }}" method="POST">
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
                    <span>Категории еще не добавлены.</span>
                </div>
            </div>
        @endforelse
    </div>
    <h3 id="notFoundMsg" class="not-found-msg">Категория не найдена</h3>
    <div class="pagination" id="paginationContainer"></div>

    <a href="{{ route('form_category') }}" class="add-btn">+</a>

    <div id="deleteConfirmModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-box list-item">
            <h3 class="modal-title">ПОДТВЕРЖДЕНИЕ УДАЛЕНИЯ</h3>
            <p class="modal-text">Вы точно хотите удалить категорию <strong id="modalCategoryName"></strong>?</p>
            <div class="custom-modal-actions item-actions">
                <button type="button" id="cancelDeleteBtn" class="btn-edit">Отмена</button>
                <button type="button" id="confirmDeleteBtn" class="btn-delete">Удалить</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new CatalogManager({
                itemSelector: '.category-item',
                searchSelector: '#searchInput',
                paginationSelector: '#paginationContainer',
                notFoundSelector: '#notFoundMsg',
                itemsPerPage: 5
            });

            const modal = document.getElementById('deleteConfirmModal');
            const modalCategoryName = document.getElementById('modalCategoryName');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');
            let formToSubmit = null;

            document.querySelectorAll('.js-open-delete-modal').forEach(button => {
                button.addEventListener('click', () => {
                    formToSubmit = button.closest('form');
                    modalCategoryName.textContent = `«${button.dataset.categoryName}»`;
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
    <a href="{{ route('form_category') }}" class="add-btn">+</a>
@endsection
