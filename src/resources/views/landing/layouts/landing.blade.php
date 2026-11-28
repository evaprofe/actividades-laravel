<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · Tokio</title>
    <link rel="stylesheet" href="{{ asset('css/tokio.css') }}">
</head>
<body>
    <header>
        @include('_partials.nav')
    </header>

    <main>
        @include('_partials.messages')
        @yield('content')
    </main>

    @include('_partials.footer')
</body>
</html>
