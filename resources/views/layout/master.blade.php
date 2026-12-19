<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @include('layout.bootstrap')
</head>
<body>
    @include('layout.header')

    @yield('content')

    <script src="{{asset('bootstrap-5.0.2-dist\js\bootstrap.bundle.min.js')}}"></script>
</body>
</html>