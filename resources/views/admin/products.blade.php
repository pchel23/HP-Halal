@extends('layouts.app_admin')
@section('title', 'Продукты')
@section('content')
@include('layouts.modal')
    <h1 class="main-title">ПРОДУКТЫ</h1>
    <div class="top-controls">
        <input type="text" id="searchInput" class="search-input" placeholder="Напишите название...">
        <select id="categorySelect" class="search-input">
            <option value="all">Все категории</option>
            @foreach ($products->unique('category_id') as $item)
                @if ($item->category_id)
                    <option value="{{ $item->category_id }}">{{ $item->category_name }}</option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="list-container">
        @forelse($products as $product)
            <div class="list-item product-item {{ $product->delet ? 'is-deleted' : '' }}"
                 data-name="{{ $product->name_product }}"
                 data-category="{{ $product->category_id }}">
                <div class="item-info">
                    @if($product->img_product)
                        <img src="{{ asset($product->img_product) }}" alt="{{ $product->name_product }}">
                    @endif
                    <strong>№ {{ $product->id }}:</strong>
                    <span>название: {{ $product->name_product }}</span>
                    <span>описание: {{ $product->description }}</span>
                    <span>категория: {{ $product->category_name }}</span>
                    <span>цена: {{ $product->price }}</span>
                    @if($product->delet)
                        <span class="badge-deleted">(Удалён)</span>
                    @endif
                </div>
                <div class="item-actions">
                    <a href="{{ route('admin.product.edit', $product->id) }}" class="btn-edit">Редактировать</a>

                    @if(!$product->delet)
                        <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn-delete js-open-delete-modal"
                                    data-product-name="{{ $product->name_product }}">
                                Удалить
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.product.restore', $product->id) }}" method="POST">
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
                    <span>Продукты еще не добавлены.</span>
                </div>
            </div>
        @endforelse
    </div>
    <h3 id="notFoundMsg" class="not-found-msg">Блюдо не найдено</h3>
    <div class="pagination" id="paginationContainer"></div>

    <a href="{{ route('form_product') }}" class="add-btn">+</a>

    <div id="deleteConfirmModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-box list-item">
            <h3 class="modal-title">ПОДТВЕРЖДЕНИЕ УДАЛЕНИЯ</h3>
            <p class="modal-text">Вы точно хотите удалить продукт <strong id="modalProductName"></strong>?</p>
            <div class="custom-modal-actions item-actions">
                <button type="button" id="cancelDeleteBtn" class="btn-edit">Отмена</button>
                <button type="button" id="confirmDeleteBtn" class="btn-delete">Удалить</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new CatalogManager({
                itemSelector: '.product-item',
                searchSelector: '#searchInput',
                categorySelectSelector: '#categorySelect',
                paginationSelector: '#paginationContainer',
                notFoundSelector: '#notFoundMsg',
                itemsPerPage: 5
            });

            const modal = document.getElementById('deleteConfirmModal');
            const modalProductName = document.getElementById('modalProductName');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');
            let formToSubmit = null;

            document.querySelectorAll('.js-open-delete-modal').forEach(button => {
                button.addEventListener('click', () => {
                    formToSubmit = button.closest('form');
                    modalProductName.textContent = `«${button.dataset.productName}»`;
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
