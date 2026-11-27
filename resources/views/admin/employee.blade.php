@extends('layouts.app_admin')
@section('title', 'Сотрудники')
@section('content')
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
            <div class="list-item user-item" data-name="{{ $user->name }}"
                data-category="{{ $user->point_id }}">
                <div class="item-info">
                    <strong>№ {{ $user->id }}:</strong>
                    <span>Имя: {{ $user->name }}</span>
                    <span>Эл. почта: {{ $user->email }}</span>
                    <span>Точка работы: {{ $user->point_address }}</span>
                </div>
                <div class="item-actions">
                    <a href="{{ route('admin.employee.edit', $user->id) }}" class="btn-edit">Редактировать</a>
                    <form action="{{ route('admin.employee.delete', $user->id) }}" method="POST" ...>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Удалить</button>
                    </form>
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
        });
    </script>
@endsection
