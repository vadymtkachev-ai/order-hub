@extends('layouts.app')

@use(App\Enums\OrderStatus)

@section('content')
    <h1>Orders</h1>

    <p>
        <a href="{{route('shops.index')}}">To shops</a>
    </p>

    @if($shopName)
        <h2>Current shop: {{$shopName}}</h2>
    @endif

    <p>
        Filter:
        <a href="{{route('orders.index', request()->except(['status', 'page']))}}">All</a>&nbsp;
        @foreach(OrderStatus::cases() as $case)
            <a href="{{route('orders.index', ['status'=>$case->value] + request()->except(['status', 'page']))}}">{{$case->label()}}</a>
        @endforeach
    </p>

    @if($status)
        <p><em>Current filter:</em> <b>{{$status->label()}}</b></p>
    @endif

    @if($orders->isNotEmpty())
        <table>

            <thead>
            <tr>
                <th>#</th>
                <th>Shop Name</th>
                <th>Number</th>
                <th>Customer Name</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
            </thead>

            <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{$orders->firstItem() + $loop->index}}</td>
                    <td>{{$order->shop->name}}</td>
                    <td>{{$order->number}}</td>
                    <td>{{$order->customer_name}}</td>
                    <td>{{number_format($order->total, 2, '.', ' ')}}</td>
                    <td>{{$order->status->label()}}</td>
                    <td>{{$order->ordered_at->format('d.m.Y H:i')}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div>
            {{$orders->links()}}
        </div>
    @else
        <p>No orders found</p>
    @endif
@endsection
