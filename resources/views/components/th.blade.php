@props(['align' => 'left', 'cols'])

<th {{ $attributes->class([
    'px-4 py-2 text-sm font-semibold text-gray-600 bg-gray-100',
    'text-left' => $align === 'left',
    'text-center' => $align === 'center',
    'text-right' => $align === 'right',
    ]) }}
>{{ $slot }}</th>
