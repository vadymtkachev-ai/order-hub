<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{--    <title>@yield('title', 'Order Hub')</title>--}}
    <title>
        @section('title')
            Order Hub
        @show
    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="bg-gray-50 text-gray-900">
@auth
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex gap-6 items-center">
            <a href="{{ route('shops.index') }}"
                @class([
                     'font-semibold hover:text-blue-600',
                     'text-red-600' => request()->routeIs('shops.*'),
                 ])
            >Shops</a>
            <a href="{{ route('orders.index') }}"
                @class([
                         'font-semibold hover:text-blue-600',
                         'text-red-600' => request()->routeIs('orders.*'),
                     ])
            >Orders</a>
            <a href="{{route('users.index')}}"
                @class([
                         'font-semibold hover:text-blue-600',
                         'text-red-600' => request()->routeIs('users.*'),
                     ])
            >Users</a>
            <span class="text-sm text-gray-600">User: {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('login.destroy') }}">
                @csrf
                <button type="submit" class="font-semibold hover:text-blue-600 cursor-pointer">Logout</button>
            </form>
        </div>
    </nav>
@endauth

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
