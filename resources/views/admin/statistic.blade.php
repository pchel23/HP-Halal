 @extends('layouts.app_admin')
@section('title', 'Статистика')
@section('content')
    <h1 class="main-title">Статистика спроса</h1>

    <!-- Фильтр по месяцу и году -->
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

    <!-- Краткая сводка -->
    <div style="display: flex; gap: 20px; margin-bottom: 25px;">
        <div style="padding: 15px 20px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e0e0e0;">
            <div style="font-size: 14px; color: #666;">Заказов за месяц:</div>
            <strong style="font-size: 22px;">{{ $totalOrders }}</strong>
        </div>
        <div style="padding: 15px 20px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e0e0e0;">
            <div style="font-size: 14px; color: #666;">Выручка за месяц:</div>
            <strong style="font-size: 22px;">{{ number_format($totalRevenue, 0, '.', ' ') }} руб.</strong>
        </div>
    </div>
    @if(count($labels) > 0)
        <div style="max-width: 850px; background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e0e0e0;">
            <canvas id="demandChart"></canvas>
        </div>

      <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const ctx = document.getElementById('demandChart').getContext('2d');

                new Chart(ctx, {
                    type: 'bar', // Можно поменять на 'pie' или 'doughnut' для круговой диаграммы
                    data: {
                        labels: @json($labels),
                        datasets: [{
                            label: 'Количество проданных шт.',
                            data: @json($data),
                            backgroundColor: 'rgba(54, 162, 235, 0.7)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1,
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @else
        <p style="color: #666; font-size: 16px;">За выбранный месяц заказов пока нет.</p>
    @endif
@endsection
