@extends('layouts.auth')

@section('title', 'ثبت‌نام در سایت')

@section('header', 'عضویت در سایت')
@section('subheader', 'لطفاً اطلاعات خود را به دقت وارد کنید')

@section('content')
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-r-4 border-red-500 p-4 rounded-lg">
            <div class="space-y-2">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-red-700 text-sm">{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- نام کامل -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                نام کامل
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       required
                       class="block w-full pr-10 pl-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('name') border-red-500 @enderror"
                       placeholder="علی محمدی">
            </div>
            @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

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
                       pattern="09[0-9]{9}"
                       maxlength="11"
                       class="block w-full pr-10 pl-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('mobile') border-red-500 @enderror"
                       placeholder="09123456789">
            </div>
            <p class="mt-1 text-xs text-gray-500">شماره موبایل باید 11 رقم و با 09 شروع شود</p>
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

        <!-- تکرار رمز عبور -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                تکرار رمز عبور
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       required
                       class="block w-full pr-10 pl-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                       placeholder="********">
            </div>
        </div>

        <!-- دکمه ثبت‌نام -->
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium py-3 px-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            ثبت‌نام در سایت
        </button>

        <!-- لینک ورود -->
        <div class="text-center pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">
                قبلاً ثبت‌نام کرده‌اید؟
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline transition">
                    وارد شوید
                </a>
            </p>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        // اعتبارسنجی سمت کاربر برای موبایل
        const mobileInput = document.getElementById('mobile');
        if (mobileInput) {
            mobileInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);
                if (this.value.length === 11 && !this.value.startsWith('09')) {
                    this.setCustomValidity('شماره موبایل باید با 09 شروع شود');
                } else {
                    this.setCustomValidity('');
                }
            });
        }
    </script>
@endpush
