{{-- resources/views/tickets/create.blade.php --}}
@extends('layouts.app')

@section('title', 'ایجاد تیکت جدید')
@section('header_title', 'ایجاد تیکت جدید')
@section('tickets_active', 'bg-gray-700')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">ثبت تیکت جدید</h2>
            <a href="{{ route('ticket.index') }}" class="text-blue-600 hover:text-blue-800">
                ← بازگشت
            </a>
        </div>

        {{-- نمایش خطاها --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- فرم --}}
        <form action="{{ route('ticket.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- فیلد عنوان --}}
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-bold mb-2">
                    عنوان <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                    placeholder="مثال: مشکل در ورود به سیستم"
                    required
                >
                @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- فیلد توضیحات --}}
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-bold mb-2">
                    توضیحات <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="description"
                    id="description"
                    rows="6"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                    placeholder="توضیحات کامل مشکل خود را وارد کنید..."
                    required
                >{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- فیلد فایل (فقط PDF و عکس) --}}
            <div class="mb-4">
                <label for="file" class="block text-gray-700 font-bold mb-2">
                    فایل پیوست <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                    <input
                        type="file"
                        name="file"
                        id="file"
                        accept=".pdf,image/*"
                        class="hidden"
                        required
                    >
                    <label for="file" class="cursor-pointer">
                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        <span class="text-blue-600 hover:text-blue-800">برای آپلود کلیک کنید</span>
                        <p class="text-gray-500 text-sm mt-1">فایل‌های مجاز: PDF, JPG, PNG (حداکثر 5 مگابایت)</p>
                    </label>
                </div>
                <div id="file-name" class="mt-2 text-sm text-gray-600 hidden">
                    فایل انتخاب شده: <span id="selected-file-name"></span>
                </div>
                @error('file')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- دکمه ارسال --}}
            <div class="flex gap-3">
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition"
                >
                    ثبت تیکت
                </button>
                <a
                    href="{{ route('ticket.index') }}"
                    class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition text-center"
                >
                    انصراف
                </a>
            </div>
        </form>
    </div>

    <script>
        // نمایش نام فایل انتخاب شده
        const fileInput = document.getElementById('file');
        const fileNameDiv = document.getElementById('file-name');
        const selectedFileName = document.getElementById('selected-file-name');

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                selectedFileName.textContent = this.files[0].name;
                fileNameDiv.classList.remove('hidden');
            } else {
                fileNameDiv.classList.add('hidden');
            }
        });
    </script>
@endsection
