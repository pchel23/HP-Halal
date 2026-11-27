<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Меню</title>
    <link rel="stylesheet" href="/css/card.css">
    <link rel="stylesheet" href="/css/menu-point.css">
    <script src="{{ asset('js/catalog.js') }}" defer></script>
    <script src="{{ asset('js/index.js') }}" defer></script>
    @auth
        <script src="/js/modal.js" defer></script>
        <meta name="csrf-token" content="{{ csrf_token() }}">
    @endauth
</head>

<body>
    <div class="banner">
        <div class="top-controls">
            <input type="text" id="searchInput" class="search-input" placeholder="Напишите название...">
            <a href="{{ route('worker.cart') }}" class="cart-icon" style="text-decoration: none;">🛒</a>
        </div>
    </div>

    <div class="category-wrapper">
        <button type="button" class="arrow" id="catPrev">&larr;</button>
        <div class="category-list" id="categoryList">
            <button class="category-btn active" data-category="all">Все</button>
            @foreach ($categories as $category)
                <button class="category-btn" data-category="{{ $category->id }}">
                    {{ $category->category_name }}
                </button>
            @endforeach
        </div>
        <button type="button" class="arrow" id="catNext">&rarr;</button>
    </div>

    <h2 class="page-title" id="currentCategoryTitle">Все</h2>
    <div class="grid-container">
        @forelse($products as $product)
            <div class="product-card" @guest onclick="window.location.href='{{ route('authorization') }}'" @endguest
                data-id="{{ $product->id }}" data-name="{{ $product->name_product }}"
                data-description="{{ $product->description }}" data-price="{{ $product->price }}"
                data-category="{{ $product->category_id }}"
                data-image="{{ $product->img_product ? asset($product->img_product) : '' }}">
                <div class="product">
                    @if ($product->img_product)
                        <img class="product-image" src="{{ asset($product->img_product) }}"
                            alt="{{ $product->name_product }}">
                    @endif
                    <p><span>Название:</span> {{ $product->name_product }}</p>
                    <p><span>Категория:</span> {{ $product->category_name }}</p>
                </div>

                <div class="product-controls">
                    <div class="price-value">{{ $product->price }} руб+</div>
                </div>
            </div>
        @empty
            <h3 id="emptyProductMsg">Продукты еще не добавлены.</h3>
        @endforelse
    </div>
    </div>
    
    <h3 id="notFoundMsg" style="display: none; text-align: center;">Ничего не найдено</h3>

    <div class="pagination" id="paginationContainer"></div>

    <div class="modal-overlay" id="productModalOverlay">
        <div class="product-modal">
            <div class="close-btn" id="closeModalBtn">&times;</div>

            <img id="modalProductImg" class="modal-image-placeholder">

            <div class="product-infor">
                <h3 id="modalProductName"></h3>
                <p id="modalProductDesc">Состав: описание</p>
            </div>

            <div class="addons-title" id="addonsTitle">Добавки по вкусу</div>

            <div id="addonsContainer">
                @foreach ($addons as $addon)
                    <div class="addon-row" data-id="{{ $addon->id }}" data-price="40"
                        data-category="{{ $addon->category_id }}">
                        <span class="addon-name">{{ $addon->name_addon }}</span>
                        <div class="addon-dots"></div>
                        <span class="addon-price">+ 40руб</span>
                        <div class="addon-checkbox"></div>
                    </div>
                @endforeach
            </div>

            <button class="add-btn" id="modalAddBtn">Добавить за цена +</button>
        </div>
    </div>
</body>

</html>
