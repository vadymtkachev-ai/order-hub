@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4 text-gray-700">Edit shop</h1>

    <div class="mb-4">
        <a class="rounded px-3 py-1 text-sm bg-gray-200 hover:bg-gray-300" href="{{route('shops.index')}}">Back</a>
    </div>

    <form method="POST" action="{{ route('shops.update', $shop) }}">
        @csrf
        @method('PUT')

        @include('partials._shop-form')

        <button
            class="rounded px-4 py-2 mt-8 border bg-blue-600 text-white hover:bg-blue-700 border-gray-600 cursor-pointer"
            type="submit">Update
        </button>
    </form>
@endsection
