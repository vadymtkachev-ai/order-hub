@extends('layouts.app')

@section('title')Users - @parent()@endsection

@section('content')
    <h1 class="text-2xl font-bold my-4">Users</h1>

    @if($users->isNotEmpty())
        <table class="w-full bg-white rounded shadow-sm">
            <thead>
            <tr>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Name</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Email</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 bg-gray-100">Role</th>
            </tr>
            </thead>

            <tbody>
            @foreach($users as $user)
                <tr>
                    <td class="px-4 py-2 border-t border-gray-200">{{$user->name}}</td>
                    <td class="px-4 py-2 border-t border-gray-200">{{$user->email}}</td>
                    <td class="px-4 py-2 border-t border-gray-200">{{$user->role->value}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
