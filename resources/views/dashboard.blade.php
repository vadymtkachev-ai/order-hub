@extends('layouts.app')

@section('title')
    Dashboard - @parent()
@endsection

@push('scripts')
    @vite('resources/js/dashboard.js')
@endpush

@section('content')
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
    <div id="orders-app"></div>
@endsection
