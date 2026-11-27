@extends('layouts.app_admin')
@section('title', 'Дополнения')
@section('content')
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
            <div class="list-item addon-item" data-name="{{ $addon->name_addon }}"
                data-category="{{ $addon->category_id }}">
                <div class="item-info">
                    <strong>№ {{ $addon->id }}:</strong>
                    <span>название: {{ $addon->name_addon }}</span>
                    <span>категория: {{ $addon->category_name }}</span>
                </div>
                <div class="item-actions">
                    <a href="{{ route('admin.addon.edit', $addon->id) }}" class="btn-edit">Редактировать</a>
                    <form action="{{ route('admin.addon.delete', $addon->id) }}" method="POST" ...>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Удалить</button>
                    </form>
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
        });
    </script>
@endsection
