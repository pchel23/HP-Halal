@extends('layouts.app_admin')
@section('title', 'Отчет')
@section('content')
    <h1 class="main-title">Отчет по выполненным заказам</h1>

    <form method="GET" action="{{ url()->current() }}" style="display: flex; gap: 12px; align-items: center; margin-bottom: 20px;">
        <label>Месяц:</label>
        <select name="month" onchange="this.form.submit()" style="padding: 6px 10px; border-radius: 5px; border: 1px solid #ccc;">
            @php
                $months = [
                    1 => 'Январь', 2 => 'Февраль', 3 => 'Март', 4 => 'Апрель',
                    5 => 'Май', 6 => 'Июнь', 7 => 'Июль', 8 => 'Август',
                    9 => 'Сентябрь', 10 => 'Октябрь', 11 => 'Ноябрь', 12 => 'Декабрь'
                ];
            @endphp
            @foreach($months as $num => $name)
                <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>
                    {{ $name }}
                </option>
            @endforeach
        </select>

        <label>Год:</label>
        <select name="year" onchange="this.form.submit()" style="padding: 6px 10px; border-radius: 5px; border: 1px solid #ccc;">
            @for($y = now()->year; $y >= 2024; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endfor
        </select>
    </form>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div style="padding: 15px 20px; background: #fff; border-radius: 8px; border: 1px solid #e0e0e0;">
            <div style="font-size: 14px; color: #666;">Выполнено заказов:</div>
            <strong style="font-size: 22px;">{{ $orders->count() }} шт.</strong>
        </div>
        <div style="padding: 15px 20px; background: #fff; border-radius: 8px; border: 1px solid #e0e0e0;">
            <div style="font-size: 14px; color: #666;">Итоговая стоимость:</div>
            <strong style="font-size: 22px;">{{ number_format($totalRevenue, 0, '.', ' ') }} руб.</strong>
        </div>
    </div>

    <div class="list-container">
        @forelse($orders as $order)
            <div class="list-item">
                <div class="item-info">
                    <strong>Заказ № {{ $order->id }}</strong>
                    <span style="color: #666; margin-left: 8px;">от {{ $order->created_at->format('d.m.Y H:i') }}</span>

                    <div style="font-size: 14px; margin-top: 8px;">
                        @if(is_array($order->items))
                            @foreach($order->items as $item)
                                <div style="margin-bottom: 4px;">
                                    <span>• {{ $item['name_product'] ?? 'Товар' }} × {{ $item['amount'] ?? 1 }} ({{ $item['total_price'] ?? 0 }} руб.)</span>
                                    @if(!empty($item['addons']))
                                        <div style="font-size: 12px; color: #666; padding-left: 14px;">
                                            Добавки: {{ collect($item['addons'])->map(fn($id) => $addonsMap[$id] ?? null)->filter()->implode(', ') }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="item-actions" style="text-align: right;">
                    <div style="font-size: 12px; color: #28a745; margin-bottom: 4px;">Выдан</div>
                    <strong style="font-size: 18px;">{{ number_format($order->total_price, 0, '.', ' ') }} руб.</strong>
                </div>
            </div>
        @empty
            <div class="list-item">
                <div class="item-info">
                    <span>Выполненных заказов за выбранный месяц нет.</span>
                </div>
            </div>
        @endforelse
    </div>

  <a href="{{ route('admin.report.pdf', ['month' => $month, 'year' => $year]) }}"
   class="add-btn"
   title="Скачать PDF-отчет">+</a>

@endsection
