@extends('layouts.app')

@use(App\Enums\OrderStatus)
@use(App\Http\Controllers\OrderController)

@push('scripts')
    @vite('resources/js/orders.js')
@endpush

@section('content')
    <h1 class="text-2xl font-bold mb-4">Orders</h1>

    @if($shopName)
        <h2 class="text-lg font-semibold mb-4">Current shop: {{$shopName}}</h2>
    @endif

    <div class="flex gap-2 mb-4 items-center">
        <em>Filter:</em>
        <a @class([
            'rounded px-3 py-1 text-sm border border-gray-300',
            'bg-blue-600 text-white' => !$status,
            'bg-white hover:bg-gray-100' => $status,
        ]) href="{{route('orders.index', request()->except(['status', 'page']))}}">All</a>
        @foreach(OrderStatus::cases() as $case)
            <a @class([
                'rounded px-3 py-1 text-sm border border-gray-300',
                'bg-blue-600 text-white' => $status === $case,
                'bg-white hover:bg-gray-100' => $status !== $case,
            ]) href="{{route('orders.index', ['status'=>$case->value] + request()->except(['status', 'page']))}}">{{$case->label()}}</a>
        @endforeach
    </div>

    @if($orders->isNotEmpty())
        <table class="w-full bg-white rounded shadow-sm">

            <thead>
            <tr>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">#</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Shop Name</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Number</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Customer Name</th>
                <th class="px-4 py-2 text-right text-sm font-semibold text-gray-600 bg-gray-100 whitespace-nowrap">
                    Total
                </th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Status</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Date</th>
            </tr>
            </thead>

            <tbody>
            @foreach($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border-t border-gray-200">{{$orders->firstItem() + $loop->index}}</td>
                    <td class="px-4 py-2 border-t border-gray-200">{{$order->shop->name}}</td>
                    <td class="px-4 py-2 border-t border-gray-200">
                        <a class="text-blue-700 hover:text-red-600" href="{{route('orders.show', $order)}}">{{$order->number}}</a>
                    </td>
                    <td class="px-4 py-2 border-t border-gray-200">{{$order->customer_name}}</td>
                    <td class="px-4 py-2 border-t border-gray-200 text-right whitespace-nowrap">{{number_format($order->total, 2, '.', ' ')}}</td>
                    <td class="px-4 py-2 border-t border-gray-200"><span
                            class="{{$order->status->color()}}">{{$order->status->label()}}</span></td>
                    <td class="px-4 py-2 border-t border-gray-200">{{$order->ordered_at->format('d.m.Y H:i')}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{$orders->links()}}
        </div>
    @else
        <p>No orders found</p>
    @endif
@endsection
