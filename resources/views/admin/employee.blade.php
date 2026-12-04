@extends('layouts.app_admin')
@section('title', 'Сотрудники')
@section('content')
@include('layouts.modal')
    <h1 class="main-title">СОТРУДНИКИ</h1>
    <div class="top-controls">
        <input type="text" id="searchInput" class="search-input" placeholder="Напишите ФИО сотрудника...">
        <select id="addressSelect" class="search-input">
            <option value="all">Все точки</option>
            @foreach ($users->unique('point_id') as $item)
                @if ($item->point_id)
                    <option value="{{ $item->point_id }}">{{ $item->point_address }}</option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="list-container">
        @forelse($users as $user)
            @php
                $isDismissed = (int) $user->status_id === 2;
            @endphp

            <div class="list-item user-item {{ $isDismissed ? 'is-deleted' : '' }}" data-name="{{ $user->name }}"
                data-category="{{ $user->point_id }}">
                <div class="item-info">
                    <strong>№ {{ $user->id }}:</strong>
                    <span>Имя: {{ $user->name }}</span>
                    <span>Эл. почта: {{ $user->email }}</span>
                    <span>Точка работы: {{ $user->point_address }}</span>
                </div>
                <div class="item-actions">
                    <a href="{{ route('admin.employee.edit', $user->id) }}" class="btn-edit">Редактировать</a>

                    @if(!$isDismissed)
                        <form action="{{ route('admin.employee.delete', $user->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn-delete js-open-delete-modal"
                                    data-employee-name="{{ $user->name }}">
                                Удалить
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.employee.restore', $user->id) }}" method="POST">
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
                    <span>Сотрудники еще не добавлены.</span>
                </div>
            </div>
        @endforelse
    </div>
    <h3 id="notFoundMsg" class="not-found-msg">Сотрудник не найден</h3>
    <div class="pagination" id="paginationContainer"></div>

    <a href="{{ route('form_employee') }}" class="add-btn">+</a>

    <div id="deleteConfirmModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-box list-item">
            <h3 class="modal-title">ПОДТВЕРЖДЕНИЕ УДАЛЕНИЯ</h3>
            <p class="modal-text">Вы точно хотите удалить сотрудника <strong id="modalEmployeeName"></strong>?</p>
            <div class="custom-modal-actions item-actions">
                <button type="button" id="cancelDeleteBtn" class="btn-edit">Отмена</button>
                <button type="button" id="confirmDeleteBtn" class="btn-delete">Удалить</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new CatalogManager({
                itemSelector: '.user-item',
                searchSelector: '#searchInput',
                categorySelectSelector: '#addressSelect',
                paginationSelector: '#paginationContainer',
                notFoundSelector: '#notFoundMsg',
                itemsPerPage: 5
            });

            const modal = document.getElementById('deleteConfirmModal');
            const modalEmployeeName = document.getElementById('modalEmployeeName');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');
            let formToSubmit = null;

            document.querySelectorAll('.js-open-delete-modal').forEach(button => {
                button.addEventListener('click', () => {
                    formToSubmit = button.closest('form');
                    modalEmployeeName.textContent = `«${button.dataset.employeeName}»`;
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


