<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отчет_{{ $monthName }}_{{ $year }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #222;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        #pdf-content {
            background: #fff;
            max-width: 750px;
            margin: 0 auto;
            padding: 30px;
            box-sizing: border-box;
        }
        h1 {
            font-size: 20px;
            text-align: center;
            margin-top: 0;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            color: #555;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f0f0f0;
        }
        .summary {
            text-align: right;
            font-size: 15px;
            font-weight: bold;
            line-height: 1.6;
        }
        .top-bar {
            max-width: 750px;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            padding: 8px 16px;
            background: #8b1e1e;
            color: #fff;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="{{ route('admin.report', ['month' => request('month'), 'year' => request('year')]) }}" class="btn" style="background: #555;">
            &larr; Назад к отчетам
        </a>
        <span id="status-text" style="color: #333; font-weight: bold;">Формирование и скачивание PDF...</span>
        <button class="btn" onclick="downloadPDF()">Скачать ещё раз</button>
    </div>
    <div id="pdf-content">
        <h1>Отчет по выполненным заказам (HP Halal)</h1>
        <div class="subtitle">Период: {{ $monthName }} {{ $year }} г.</div>

        <table>
            <thead>
                <tr>
                    <th style="width: 13%;">№ заказа</th>
                    <th style="width: 22%;">Дата и время</th>
                    <th style="width: 45%;">Состав заказа</th>
                    <th style="width: 20%;">Стоимость</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>№ {{ $order->id }}</td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            @if(is_array($order->items))
                                @foreach($order->items as $item)
                                    <div style="margin-bottom: 3px;">
                                        • {{ $item['name_product'] ?? 'Товар' }} × {{ $item['amount'] ?? 1 }} ({{ $item['total_price'] ?? 0 }} руб.)
                                        @if(!empty($item['addons']))
                                            <div style="font-size: 11px; color: #555; padding-left: 10px;">
                                                Добавки: {{ collect($item['addons'])->map(fn($id) => $addonsMap[$id] ?? null)->filter()->implode(', ') }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                        </td>
                        <td>{{ number_format($order->total_price, 0, '.', ' ') }} руб.</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">За выбранный период выполненных заказов нет.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            Всего выполненных заказов: {{ $orders->count() }} шт. <br>
            Итоговая стоимость: {{ number_format($totalRevenue, 0, '.', ' ') }} руб.
        </div>
    </div>

      <script src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>
    <script>
        function downloadPDF() {
            const element = document.getElementById('pdf-content');
            const options = {
                margin:       10,
                filename:     'otchet_{{ $monthName }}_{{ $year }}.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(options).from(element).save().then(() => {
                document.getElementById('status-text').innerText = 'Файл PDF успешно скачан!';
            });
        }

        window.addEventListener('load', () => {
            if (typeof html2pdf !== 'undefined') {
                downloadPDF();
            } else {
                document.getElementById('status-text').innerText = 'Файл html2pdf.bundle.min.js не найден в public/js/';
            }
        });
    </script>

</body>
</html>
