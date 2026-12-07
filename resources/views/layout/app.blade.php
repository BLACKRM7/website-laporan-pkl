<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laporan PKL') | HUMMATECH</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('layout.navbar')

    <main>
        @yield('content')
    </main>

    @include('layout.footer')

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>