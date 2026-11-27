@extends('layouts.app_admin')
@section('title', 'Поступившие заказы')
@section('content')
    <h1 class="main-title">Поступившие заказы</h1>

    @if (session('success'))
        <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
    @endif

    <div class="top-controls">
        <input type="text" id="searchInput" class="search-input" placeholder="Поиск по номеру заказа...">
    </div>

    <div class="list-container">
        @forelse($orders as $order)
            <div class="list-item order-item" data-name="{{ $order->id }}">
                <div class="item-info">
                    <strong>Заказ № {{ $order->id }}</strong>
                    <span>— {{ $order->total_price }} руб.</span>
                    <div style="font-size: 14px; margin-top: 5px;">
                        @if (is_array($order->items))
                            @foreach ($order->items as $item)
                                <div style="margin-bottom: 4px;">
                                    <div>
                                        {{ $item['name_product'] ?? 'Товар' }} × {{ $item['amount'] ?? 1 }}
                                        ({{ $item['total_price'] ?? 0 }} руб.)
                                    </div>
                                    @if (!empty($item['addons']))
                                        <div style="font-size: 12px; color: #666; padding-left: 10px;">
                                            Добавки:
                                            {{ collect($item['addons'])->map(fn($id) => $addonsMap[$id] ?? null)->filter()->implode(', ') }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="item-actions" style="display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                    <span>Статус: <strong>{{ $order->status_name }}</strong></span>

                    <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <select name="status_order_id" onchange="this.form.submit()"
                            {{ $order->status_order_id >= 4 ? 'disabled' : '' }}
                            style="padding: 5px 8px; border-radius: 4px; border: 1px solid #ccc; cursor: pointer;">
                            @foreach ($statuses as $id => $name)
                                <option value="{{ $id }}" {{ $order->status_order_id == $id ? 'selected' : '' }}
                                    {{ $id < $order->status_order_id ? 'disabled' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

            </div>
        @empty
            <div class="list-item">
                <div class="item-info">
                    <span>Поступившие заказы еще не добавлены.</span>
                </div>
            </div>
        @endforelse
    </div>

    <h3 id="notFoundMsg" style="display: none; text-align: center; margin-top: 20px;">Заказ не найден</h3>
    <div class="pagination" id="paginationContainer"></div>

    <script src="{{ asset('js/catalog.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new CatalogManager({
                itemSelector: '.order-item',
                searchSelector: '#searchInput',
                paginationSelector: '#paginationContainer',
                notFoundSelector: '#notFoundMsg',
                itemsPerPage: 5
            });
        });
    </script>

    <a href="{{ route('worker.menu') }}" class="add-btn">+</a>
@endsection
