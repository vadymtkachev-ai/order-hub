@extends('layouts.app')

@section('title')Order {{ $order->number }} - @parent()@endsection

@section('content')
    <a class="text-blue-700 hover:text-red-600" href="{{ route('orders.index') }}">Back to orders</a>

    <h1 class="text-2xl font-bold my-4">Order {{ $order->number }}</h1>

    <div class="bg-white rounded shadow-sm p-4 space-y-2">
        <p><strong>Shop:</strong> {{ $order->shop->name }}</p>
        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
        <p><strong>Total:</strong> {{ $order->total }}</p>
        <p><strong>Status:</strong> {{ $order->status->value }}</p>
        <p><strong>Date:</strong> {{ $order->ordered_at->format('d.m.Y H:i') }}</p>
    </div>
@endsection

