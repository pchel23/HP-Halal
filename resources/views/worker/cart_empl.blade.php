<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Корзина сотрудника</title>
    <link rel="stylesheet" href="{{ asset('css/cart-point.css') }}">
    <script src="{{ asset('js/cart.js') }}" defer></script>
</head>
<body>
    <a href="{{ route('worker.orders') }}" class="back-btn">НАЗАД</a>

    <div class="grid-container" id="cartContainer">
        @forelse($carts as $cart)
        <div class="product-card" data-id="{{ $cart->id }}" data-single-price="{{ $cart->single_price }}">
            <div class="product">
                @if($cart->img_product)
                    <img class="product-img" src="{{ asset($cart->img_product) }}" alt="{{ $cart->name_product }}">
                @endif
                <p><span>Название:</span> {{ $cart->name_product }}</p>
                @if($cart->addons_list->isNotEmpty())
                    <div class="cart-addons">
                        <span>Добавки:</span>
                        <ul>
                            @foreach($cart->addons_list as $addon)
                                <li>{{ $addon->name_addon }} (+40 руб)</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <hr>
                <p><span>Цена:</span> <span class="item-total-price">{{ $cart->total_price }}</span></p>
            </div>
            <div class="product-controls">
                <button class="price-btn" data-action="plus">+</button>
                <div class="price-value"><span class="item-amount">{{ $cart->amount }}</span>шт.</div>
                <button class="price-btn" data-action="minus">-</button>
                <button class="price-btn" data-action="delete">🗑</button>
            </div>
        </div>
        @empty
            <h3 id="emptyCartMsg">Корзина пока пуста. <a href="{{ route('worker.menu') }}">Вернуться в меню?</a></h3>
        @endforelse
    </div>

    <div class="pagination">
        <div class="page-btn active">1</div>
        <div class="page-btn">2</div>
        <div class="page-btn">3</div>
    </div>

    <div class="price">
        <button class="checkout-btn" id="checkoutOpenBtn">ОФОРМИТЬ ЗАКАЗ</button>
        <div class="total-price">ОБЩАЯ СТОИМОСТЬ ЗАКАЗА: <span id="cartGrandTotal">{{ $totalCartPrice }}</span></div>
    </div>

    <div id="modal" class="modal-overlay">
        <div class="modal-content">
            <span class="close" id="closeCheckoutModal">&times;</span>
            @php
             $workerPoint = Auth::user()->point;

            @endphp

            @if($workerPoint)
                <div id="confirmAddressBlock">
                    <h2>Подтверждение заказа</h2>
                    <p>Точка продажи: <strong>{{ $workerPoint->address }}</strong></p>

                  <form action="{{ route('order.create') }}" method="POST">
    @csrf
    <input type="hidden" name="point_id" value="{{ Auth::user()->point_id }}">
    <button type="submit">Оформить заказ</button>
</form>

                </div>
            @else
                <div id="confirmAddressBlock">
                    <h2>Ошибка</h2>
                    <p>К вашему аккаунту сотрудника не привязана точка продажи. Обратитесь к администратору.</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
