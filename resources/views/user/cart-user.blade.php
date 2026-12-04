<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Корзина</title>
    <link rel="stylesheet" href="{{asset('css/cart-user.css')}}">
    <script src="{{ asset('js/catalog.js') }}" defer></script>
    <script src="{{ asset('js/cart.js') }}" defer></script>
</head>
<body>
    <a href="{{route('user.profile')}}" class="back-btn">НАЗАД</a>
@if(session('error'))
    <div style="color: red; font-weight: bold; margin: 10px 0;">
        {{ session('error') }}
    </div>
@endif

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
                <button class="price-btn" data-action="delete">&#128465;</button>
            </div>
        </div>
        @empty
            <h3 id="emptyCartMsg">Ваша корзина пока пуста. <a href="{{route('index')}}">Заполнить?</a></h3>
        @endforelse
    </div>

    <div class="pagination" id="paginationContainer"></div>

    <div class="price">
        <button class="checkout-btn" id="checkoutOpenBtn">СДЕЛАТЬ ЗАКАЗ</button>
        <div class="total-price">ОБЩАЯ СТОИМОСТЬ ЗАКАЗА: <span id="cartGrandTotal">{{ $totalCartPrice }}</span></div>
    </div>
    <footer>
        <h3>+7 923 876-21-65</h3>
        <h3>+7 923 584-21-67</h3>
    </footer>

    <div id="modal" class="modal-overlay">
        <div class="modal-content">
            <span class="close" id="closeCheckoutModal">&times;</span>
            @php
                $userPoint = Auth::user()->point_id ? $points->firstWhere('id', Auth::user()->point_id) : null;
            @endphp
        @if($userPoint)
            <div id="confirmAddressBlock">
                <h2>Подтверждение заказа</h2>
                <p>Забрать заказ по адресу: <strong>{{ $userPoint->address }}</strong>?</p>

                <form action="{{ route('order.create') }}" method="POST">
                    @csrf
                    <input type="hidden" name="point_id" value="{{ $userPoint->id }}">
                    <button type="submit" class="confirm-btn">Да, подтвердить</button>
                    <button type="button" id="changeAddressBtn" class="cancel-btn">Нет, выбрать другой</button>
                </form>
            </div>
        @endif
               <div id="selectAddressBlock" style="{{ $userPoint ? 'display: none;' : 'display: block;' }}">
            <form action="{{ route('order.create') }}" method="POST">
                @csrf
                <h2>Выберите адрес для заказа</h2>
                <select name="point_id" id="address" required>
                    @foreach($points as $point)
                        <option value="{{ $point->id }}" {{ Auth::user()->point_id == $point->id ? 'selected' : '' }}>
                            {{ $point->address }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="confirm-btn">Подтвердить и оформить заказ</button>
            </form>
        </div>

        </div>
    </div>
</body>
</html>
