@extends('layouts.app')

@section('title', 'داشبورد')
@section('header_title', 'داشبورد')
@section('dashboard_active', 'bg-gray-700')

@section('content')
    <div class="space-y-6">
        <div class="py-2">
            <a href="{{route("ticket.create")}}">
                <button
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition cursor-pointer"
                >
                    ثبت تیکت
                </button>
            </a>
        </div>
        <div id="app"></div>
    </div>
    @vite('resources/js/app.js')
@endsection
