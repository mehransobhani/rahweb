@extends('layouts.app')

@section('title', 'داشبورد')
@section('header_title', 'داشبورد')
@section('dashboard_active', 'bg-gray-700')

@section('content')
    <div class="space-y-6">
        <div id="admin-app"></div>
    </div>
    @vite('resources/js/app.js')
@endsection
