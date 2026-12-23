@extends('layouts.app')

@use(App\Enums\ShopStatus)
@use(App\Models\Shop)

@section('title')
    Shops - @parent
@endsection

@section('content')
    <div class="flex items-center gap-4 justify-between mb-4">
        <h1 class="text-2xl font-bold">Shops</h1>
        @can('create', Shop::class)
            <a class="rounded px-2 py-1 text-sm border border-gray-300 bg-blue-600 text-white hover:bg-blue-700"
               href="{{route('shops.create')}}">Add shop</a>
        @endcan
    </div>

    <div class="flex gap-2 mb-6 items-center">
        <em>Filter by status:</em>
        <a @class([
            'rounded border border-gray-300 px-3 py-1 text-sm',
            'bg-blue-600 text-white' => !$status,
            'bg-white text-gray-600 hover:bg-gray-100' => $status,
        ]) href="{{route('shops.index')}}">All</a>
        @foreach(ShopStatus::cases() as $case)
            <a @class([
                'rounded px-3 py-1 text-sm border border-gray-300',
                'bg-blue-600 text-white' => $status === $case,
                'bg-white text-gray-600 hover:bg-gray-100' => $status !== $case,
            ]) href="{{route('shops.index', ['status'=>$case->value])}}">{{$case->label()}}</a>
        @endforeach
    </div>

    <table class="w-full bg-white rounded shadow-sm">
        <thead>
        <tr>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">#</th>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Name</th>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Url</th>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Status</th>
            <th class="px-4 py-2 text-center text-sm font-semibold text-gray-600 bg-gray-100">Orders</th>
            @can('create', Shop::class)
                <th class="px-4 py-2 text-center text-sm font-semibold text-gray-600 bg-gray-100" colspan="2">Actions
                </th>
            @endcan
        </tr>
        </thead>
        <tbody>
        @forelse($shops as $shop)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border-t border-gray-200">{{$loop->iteration}}</td>
                <td class="px-4 py-2 border-t border-gray-200">{{$shop->name}}</td>
                <td class="px-4 py-2 border-t border-gray-200"><a class="text-blue-700 hover:text-red-600"
                                                                  href="{{$shop->url}}" target="_blank"
                                                                  rel="noopener noreferrer">{{$shop->url}}</a></td>
                <td class="px-4 py-2 border-t border-gray-200">
                    <span class="{{$shop->status->color()}}">{{$shop->status->label()}}</span>
                </td>
                <td class="px-4 py-2 text-center border-t border-gray-200">
                    <a class="px-4 py-2 text-blue-700 hover:text-red-600"
                       href="{{route('orders.index', ['shop' => $shop->id])}}">{{$shop->orders_count}}</a>
                </td>
                @can('update', $shop)
                    <td class="px-3 py-2 border-t border-gray-200 text-right text-sm"><a
                            class="rounded px-4 py-1 border border-gray-300 bg-white hover:bg-gray-100"
                            href="{{route('shops.edit', $shop)}}">Edit</a></td>
                @endcan
                @can('delete', $shop)
                    <td class="px-4 py-2 border-t border-gray-200">
                        <form method="POST" action="{{ route('shops.destroy', $shop) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button
                                class="rounded px-4 py-1 border border-gray-300 cursor-pointer text-sm bg-white hover:bg-gray-100"
                                type="submit" onclick="return confirm('Delete this shop?')">Delete
                            </button>
                        </form>
                    </td>
                @endcan
            </tr>
        @empty
            <tr>
                <td colspan="7">No shops found</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
