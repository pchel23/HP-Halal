@extends('layouts.app_admin')
@section('title', 'Дополнения')
@section('content')
@include('layouts.modal')
    <h1 class="main-title">ДОПОЛНЕНИЯ</h1>
    <div class="top-controls">
        <input type="text" id="searchInput" class="search-input" placeholder="Напишите название...">
        <select id="categorySelect" class="search-input">
            <option value="all">Все категории</option>
            @foreach ($addons->unique('category_id') as $item)
                @if ($item->category_id)
                    <option value="{{ $item->category_id }}">{{ $item->category_name }}</option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="list-container">
        @forelse($addons as $addon)
            <div class="list-item addon-item {{ $addon->delet ? 'is-deleted' : '' }}"
                 data-name="{{ $addon->name_addon }}"
                 data-category="{{ $addon->category_id }}">
                <div class="item-info">
                    <strong>№ {{ $addon->id }}:</strong>
                    <span>название: {{ $addon->name_addon }}</span>
                    <span>категория: {{ $addon->category_name }}</span>
                    @if($addon->delet)
                        <span class="badge-deleted">(Удалено)</span>
                    @endif
                </div>
                <div class="item-actions">
                    <a href="{{ route('admin.addon.edit', $addon->id) }}" class="btn-edit">Редактировать</a>

                    @if(!$addon->delet)
                        <form action="{{ route('admin.addon.delete', $addon->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn-delete js-open-delete-modal"
                                    data-addon-name="{{ $addon->name_addon }}">
                                Удалить
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.addon.restore', $addon->id) }}" method="POST">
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
                    <span>Дополнения еще не добавлены.</span>
                </div>
            </div>
        @endforelse
    </div>
    <h3 id="notFoundMsg" class="not-found-msg">Дополнение не найдено</h3>
    <div class="pagination" id="paginationContainer"></div>

    <a href="{{ route('form_addon') }}" class="add-btn">+</a>

    <div id="deleteConfirmModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-box list-item">
            <h3 class="modal-title">ПОДТВЕРЖДЕНИЕ УДАЛЕНИЯ</h3>
            <p class="modal-text">Вы точно хотите удалить дополнение <strong id="modalAddonName"></strong>?</p>
            <div class="custom-modal-actions item-actions">
                <button type="button" id="cancelDeleteBtn" class="btn-edit">Отмена</button>
                <button type="button" id="confirmDeleteBtn" class="btn-delete">Удалить</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new CatalogManager({
                itemSelector: '.addon-item',
                searchSelector: '#searchInput',
                categorySelectSelector: '#categorySelect',
                paginationSelector: '#paginationContainer',
                notFoundSelector: '#notFoundMsg',
                itemsPerPage: 5
            });

            const modal = document.getElementById('deleteConfirmModal');
            const modalAddonName = document.getElementById('modalAddonName');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');
            let formToSubmit = null;

            document.querySelectorAll('.js-open-delete-modal').forEach(button => {
                button.addEventListener('click', () => {
                    formToSubmit = button.closest('form');
                    modalAddonName.textContent = `«${button.dataset.addonName}»`;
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
