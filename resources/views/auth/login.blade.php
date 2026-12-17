@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4 text-gray-700">Login</h1>

    @auth
        <p>User: {{ auth()->user()->name }}</p>
    @endauth

    @guest

        <form class="rounded inline-block min-w-md p-2 border border-gray-400" method="POST"
              action="{{ route('login.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium" for="email">Email</label>
                <input class="rounded px-2 py-1 text-sm text-gray-600 border border-gray-400 w-full max-w-md"
                       type="email"
                       name="email" value="{{ old('email') }}">
                @error('email')
                <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium" for="password">Password</label>
                <input class="rounded px-2 py-1 text-sm text-gray-600 border border-gray-400 w-full max-w-md"
                       type="password" name="password">
            </div>

            <div class="mb-4">
                <button
                    class="rounded px-4 py-2 mt-8 border bg-blue-600 text-white hover:bg-blue-700 border-gray-600 cursor-pointer"
                    type="submit">Log in
                </button>
            </div>
        </form>
    @endguest
@endsection
