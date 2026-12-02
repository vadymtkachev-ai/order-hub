<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Order Hub')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
<nav class="bg-white border-b border-gray-200">
    <div class="max-w-6xl mx-auto px-4 py-3 flex gap-6">
        <a href="{{ route('shops.index') }}" class="font-semibold hover:text-blue-600">Shops</a>
        <a href="{{ route('orders.index') }}" class="font-semibold hover:text-blue-600">Orders</a>
    </div>
</nav>

<main class="max-w-6xl mx-auto px-4 py-6">
    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 px-4 py-2 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
