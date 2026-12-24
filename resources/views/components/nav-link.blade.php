@props(['route'])

<a href="{{ route($route . '.index') }}"
    @class([
        'font-semibold hover:text-blue-600',
        'text-red-600' => request()->routeIs($route . '.*'),
    ])
>{{ $slot  }}</a>
