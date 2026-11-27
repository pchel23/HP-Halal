@extends('layouts.app_admin')
@section('title', 'Продукты')
@section('content')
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
            <div class="list-item product-item" data-name="{{ $product->name_product }}"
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
                </div>
                <div class="item-actions">
                    <a href="{{ route('admin.product.edit', $product->id) }}" class="btn-edit">Редактировать</a>
                    <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" ...>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Удалить</button>
                    </form>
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
        });
    </script>
@endsection
