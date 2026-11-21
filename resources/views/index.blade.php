<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/card.css') }}">
    @auth
    <script src="{{ asset('js/modal.js') }}" defer></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @endauth
</head>

<body>
    <header>
        <div class="header-img">
            <div class="header-inf">

            </div>
        </div>
    </header>
    <a href="{{ auth()->check() ? route('user.profile') : route('authorization') }}" class="profil-link">
        <div class="profil-icon"></div>
    </a>
        <div class="banner">
            <div class="top-controls">
                <input type="text" class="search-input" placeholder="Напишите название...">
            </div>
        </div>

        <div class="categories">
            <span class="arrow">&larr;</span>
            <button class="category-btn">Все</button>
            <button class="category-btn">название категории</button>
            <button class="category-btn">название категории</button>
            <button class="category-btn">название категории</button>
            <span class="arrow">&rarr;</span>
        </div>

        <h2 class="page-title">Название текущей категории</h2>
        <div class="grid-container">
            @forelse($products as $product)
                <div class="product-card" @guest onclick="window.location.href='{{ route('authorization') }}'" @endguest
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name_product }}" data-description="{{ $product->description }}"
                    data-price="{{ $product->price }}" data-category="{{ $product->category_id }}"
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
        <div class="pagination">
            <div class="page-btn active">1</div>
            <div class="page-btn">2</div>
            <div class="page-btn">3</div>
        </div>

        <footer>
            <h3>+7 923 876-21-65</h3>
            <h3>+7 923 584-21-67</h3>
        </footer>

        @auth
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
                            <div class="addon-row"
                                data-id="{{ $addon->id }}"
                                data-price="40"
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
        @endauth
</body>

</html>
