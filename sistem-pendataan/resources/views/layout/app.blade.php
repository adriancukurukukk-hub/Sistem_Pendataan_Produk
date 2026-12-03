<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - My Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header>
        <nav>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('categories.index') }}">Categories</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>