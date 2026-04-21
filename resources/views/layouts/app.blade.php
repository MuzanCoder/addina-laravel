<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Addina')</title>

    @vite('resources/css/app.css')
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <!-- Alpine -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-[#f6f6f6]">

    @include('components.navbar')

    @yield('content')

</body>
</html>