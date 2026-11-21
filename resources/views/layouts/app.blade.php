<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{asset('css/user-forms.css')}}">
</head>
<body>
    <a href="{{route("index")}}" class="back-btn">НАЗАД</a>
    <div class="forms-layout">
        @yield('content')
    </div>
</body>
</html>
