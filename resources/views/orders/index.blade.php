@extends('layouts.app')

@use(App\Enums\OrderStatus)

@section('content')
    <h1>Orders</h1>

    <p>
        <a href="{{route('shops.index')}}">To shops</a>
    </p>

    <p>
        Filter:
        <a href="{{route('orders.index')}}">All</a>&nbsp;
        @foreach(OrderStatus::cases() as $case)
            <a href="{{route('orders.index', ['status'=>$case->value])}}">{{$case->label()}}</a>&nbsp;
        @endforeach
    </p>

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
        @forelse($orders as $order)
            <tr>
                <td>{{$orders->firstItem() + $loop->index}}</td>
                <td>{{$order->shop->name}}</td>
                <td>{{$order->number}}</td>
                <td>{{$order->customer_name}}</td>
                <td>{{number_format($order->total, 2, '.', ' ')}}</td>
                <td>{{$order->status->label()}}</td>
                <td>{{$order->ordered_at->format('d.m.Y H:i')}}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No orders found</td>
            </tr>
        @endforelse
        </tbody>
    </table>
    <div>
        {{$orders->links()}}
    </div>
@endsection
