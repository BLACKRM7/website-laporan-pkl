<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div id="app">
    <div class="main-wrapper main-wrapper-1">
        <div class="navbar-bg"></div>
        <!-- navbar -->
        @include('layout.admin.navbar')
        <!-- end navbar -->
        <!-- sidebar -->
        @include('layout.admin.sidebar')
        <!-- endside bar -->
        <!-- Main Content -->
        @yield('content')
        <!-- end content -->
        <!-- footer -->
        @include('layout.admin.footer')
        <!-- endfooter -->
    </div>
</div>

        <!-- script js -->
        <script src="{{ asset('')}}"></script>
</body>
</html>