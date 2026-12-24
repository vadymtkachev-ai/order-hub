@extends('layouts.app')

@use(App\Enums\OrderStatus)

@section('title')
    Order {{ $order->number }} - @parent()
@endsection

@section('content')
    <a class="text-blue-700 hover:text-red-600" href="{{ route('orders.index') }}">Back to orders</a>

    <h1 class="text-2xl font-bold my-4">Order {{ $order->number }}</h1>

    <div class="bg-white rounded shadow-sm p-4 space-y-2">
        <p><strong>Shop:</strong> {{ $order->shop->name }}</p>
        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
        <p><strong>Total:</strong> {{ $order->total }}</p>
        @can('update', $order)
            <form method="POST" action="{{ route('orders.update', $order) }}" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <label for="status"><strong>Status:</strong></label>
                <select id="status" name="status" class="rounded border border-gray-400 px-2 py-1 text-sm">
                    @foreach(OrderStatus::cases() as $case)
                        <option
                            value="{{ $case->value }}" @selected($order->status === $case)>{{ $case->label() }}</option>
                    @endforeach
                </select>
                <button type="submit"
                        class="rounded px-3 py-1 text-sm bg-blue-600 text-white hover:bg-blue-700 cursor-pointer">Save
                </button>
            </form>
        @else
            <p><strong>Status:</strong> {{ $order->status->label() }}</p>
        @endcan
        <p><strong>Date:</strong> {{ $order->ordered_at->format('d.m.Y H:i') }}</p>
    </div>
@endsection

