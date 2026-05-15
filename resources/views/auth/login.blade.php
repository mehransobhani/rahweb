@extends('layouts.auth')

@section('title', 'ورود به حساب کاربری')

@section('header', 'خوش آمدید')
@section('subheader', 'لطفاً شماره موبایل و رمز عبور خود را وارد کنید')

@section('content')
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-r-4 border-red-500 p-4 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-500 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-red-700 text-sm">{{ $errors->first() }}</span>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- شماره موبایل -->
        <div>
            <label for="mobile" class="block text-sm font-medium text-gray-700 mb-2">
                شماره موبایل
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <input type="tel"
                       name="mobile"
                       id="mobile"
                       value="{{ old('mobile') }}"
                       required
                       maxlength="11"
                       class="block w-full pr-10 pl-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('mobile') border-red-500 @enderror"
                       placeholder="09123456789">
            </div>
            <p class="mt-1 text-xs text-gray-500">شماره موبایل باید با 09 شروع شود</p>
            @error('mobile')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- رمز عبور -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                رمز عبور
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <input type="password"
                       name="password"
                       id="password"
                       required
                       class="block w-full pr-10 pl-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('password') border-red-500 @enderror"
                       placeholder="********">
            </div>
            @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- دکمه ورود -->
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium py-3 px-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            ورود به حساب کاربری
        </button>

        <!-- لینک ثبت‌نام -->
        <div class="text-center pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">
                حساب کاربری ندارید؟
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline transition">
                    ثبت‌نام کنید
                </a>
            </p>
        </div>
    </form>
@endsection
