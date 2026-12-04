<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>

<body>
    <a href="{{ route('index') }}" class="btn-back">НАЗАД</a>
    <header>
        <div class="header-img"></div>

        <div class="circle_prof">
            <div class="header-info">
                <a href="{{ route('profile_edit.edit') }}">Редактирование профиля</a>
            </div>
        </div>
    </header>

    @foreach ($currentOrders as $currentOrder)
        @if (!empty($currentOrder))
            <h2 class="profile-title">Номер вашего заказа: № {{ $currentOrder->id }}</h2>
            <div class="order-profcontainer">
                <div class="order-back">
                    <div class="upper">
                        <div class="hrs"></div>
                        <div class="circle1 {{ $currentOrder->status_order_id == 1 ? 'active-status' : '' }}">
                            <p>в обработке</p>
                        </div>
                        <div class="circle2 {{ $currentOrder->status_order_id == 2 ? 'active-status' : '' }}">
                            <p>на кухне</p>
                        </div>
                        <div class="circle3 {{ $currentOrder->status_order_id == 3 ? 'active-status' : '' }}">
                            <p>готов к выдаче</p>
                        </div>
                        <div class="circle4 {{ $currentOrder->status_order_id == 4 ? 'active-status' : '' }}">
                            <p>выдан</p>
                        </div>
                    </div>
                    <div class="downer">
                        <p>Итого к оплате: {{ $currentOrder->total_price }} руб.</p>
                        <div class="blocks">
                            @if (is_array($currentOrder->items))
                                @foreach ($currentOrder->items as $item)
                                    @php $img = $productsImages[$item['product_id']] ?? null; @endphp
                                    <div class="imgprof-placeholder" title="{{ $item['name_product'] ?? '' }}">
                                        @if ($img)
                                            <img src="{{ asset($img) }}" alt="{{ $item['name_product'] ?? '' }}"
                                                style="width: 100%; height: 100%; object-fit: cover;">
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ route('user.cart') }}" class="cart-order">Корзина</a>
        @else
            <h2 class="profile-title">У вас нет активных заказов</h2>
            <div class="order-profcontainer">
                <a href="{{ route('user.cart') }}" class="cart-order">Корзина</a>
            </div>
        @endif
    @endforeach

    <h2 class="profile-title">Ваши предыдущие заказы:</h2>

    <div class="list-profcontainer">
        @forelse(($completedOrders ?? []) as $order)
            <div class="list-back">
                <div class="list-item">
                    <div class="item-info">
                        <strong>Номер заказа: № {{ $order->id }}</strong>
                        <p>Дата заказа: {{ $order->created_at->format('d.m.Y H:i') }}</p>
                        <strong>Итого: {{ $order->total_price }} руб.</strong>
                        @php
                            $existingReview = \App\Models\Review::where('order_id', $order->id)->first();
                        @endphp

                        @if ($existingReview)
                            <span style="color: #28a745; font-weight: bold;">
                                Отзыв оставлен ({{ $existingReview->evaluation }} &#9733;)
                            </span>
                        @else
                            <a href="{{ route('reviews.create', $order->id) }}" class="revwies-order"
                                style="text-decoration: none; display: inline-block; text-align: center;">
                                Оставить отзыв
                            </a>
                        @endif


                    </div>
                    <div class="item-controls">
                        <span class="arrow">&larr;</span>
                        @if (is_array($order->items))
                            @foreach ($order->items as $item)
                                @php $img = $productsImages[$item['product_id']] ?? null; @endphp
                                <div class="img-placeholder" title="{{ $item['name_product'] ?? '' }}">
                                    @if ($img)
                                        <img src="{{ asset($img) }}" alt="{{ $item['name_product'] ?? '' }}"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    @endif

                                </div>
                            @endforeach
                        @endif
                        <span class="arrow">&rarr;</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="list-back">
                <div class="list-item">
                    <div class="item-info">
                        <p>Завершённых заказов пока нет.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="cart-order">Выйти</button>
    </form>

    @if (isset($completedOrders) && method_exists($completedOrders, 'links'))
        <div class="pagination">
            {{ $completedOrders->links() }}
        </div>
    @endif

    <footer>
        <h3>+7 923 876-21-65</h3>
        <h3>+7 923 584-21-67</h3>
    </footer>
</body>

</html>
