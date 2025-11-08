@extends('admin.layouts.app')

@section('content')
<div class="p-4 mx-auto max-w-4xl md:p-6">
    {{-- Tiêu đề --}}
    <div class="mb-6">
        <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
            Thêm Khách Hàng Mới
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Điền thông tin cơ bản và chi tiết hồ sơ khách hàng.
        </p>
    </div>

    {{-- Hiển thị lỗi Validation --}}
    @if ($errors->any())
    <div class="mb-5 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg dark:bg-red-900/20 dark:border-red-600 dark:text-red-400"
        role="alert">
        <p class="font-bold">Lỗi nhập liệu:</p>
        <ul class="mt-1 list-disc list-inside">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Form Thêm Khách Hàng --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] shadow-md">
        <form method="POST" action="{{ route('admin.customers.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                {{-- Khối thông tin cơ bản --}}
                <div class="md:col-span-2 border-b pb-4 mb-4 border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin cơ bản</h3>
                </div>

                {{-- Tên khách hàng --}}
                <div>
                    <label class="mb-2.5 block text-sm font-medium text-gray-700 dark:text-gray-300" for="name">Tên
                        Khách Hàng (*)</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full rounded-lg border border-gray-300 bg-transparent py-2.5 px-4 text-gray-800 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="mb-2.5 block text-sm font-medium text-gray-700 dark:text-gray-300" for="email">Email
                        (*)</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-lg border border-gray-300 bg-transparent py-2.5 px-4 text-gray-800 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- SĐT --}}
                <div>
                    <label class="mb-2.5 block text-sm font-medium text-gray-700 dark:text-gray-300" for="phone">Số Điện
                        Thoại</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        class="w-full rounded-lg border border-gray-300 bg-transparent py-2.5 px-4 text-gray-800 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('phone') border-red-500 @enderror">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Mật khẩu --}}
                <div>
                    <label class="mb-2.5 block text-sm font-medium text-gray-700 dark:text-gray-300" for="password">Mật
                        Khẩu (*)</label>
                    <input type="password" id="password" name="password" required
                        class="w-full rounded-lg border border-gray-300 bg-transparent py-2.5 px-4 text-gray-800 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('password') border-red-500 @enderror">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Xác nhận Mật khẩu --}}
                <div>
                    <label class="mb-2.5 block text-sm font-medium text-gray-700 dark:text-gray-300"
                        for="password_confirmation">Xác Nhận Mật Khẩu (*)</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full rounded-lg border border-gray-300 bg-transparent py-2.5 px-4 text-gray-800 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>

                {{-- Khối thông tin chi tiết --}}
                <div class="md:col-span-2 border-b pt-4 pb-4 mb-4 border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin chi tiết</h3>
                </div>

                {{-- Giới tính --}}
                <div>
                    <label class="mb-2.5 block text-sm font-medium text-gray-700 dark:text-gray-300" for="gender">Giới
                        Tính</label>
                    <div class="relative">
                        <select id="gender" name="gender"
                            class="w-full rounded-lg border border-gray-300 bg-transparent py-2.5 px-4 text-gray-800 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white appearance-none @error('gender') border-red-500 @enderror">
                            <option value="" disabled selected>Chọn giới tính</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Nam</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Nữ</option>
                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Khác</option>
                        </select>
                        <span class="absolute right-4 top-1/2 -translate-y-1/2">
                            <svg class="h-4 w-4 fill-current text-gray-400" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 12.5L15 7.5H5L10 12.5Z" />
                            </svg>
                        </span>
                    </div>
                    @error('gender') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Ngày sinh --}}
                <div>
                    <label class="mb-2.5 block text-sm font-medium text-gray-700 dark:text-gray-300"
                        for="date_of_birth">Ngày Sinh</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}"
                        class="w-full rounded-lg border border-gray-300 bg-transparent py-2.5 px-4 text-gray-800 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('date_of_birth') border-red-500 @enderror">
                    @error('date_of_birth') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Địa chỉ --}}
                <div class="md:col-span-2">
                    <label class="mb-2.5 block text-sm font-medium text-gray-700 dark:text-gray-300" for="address">Địa
                        Chỉ</label>
                    <textarea id="address" name="address" rows="2"
                        class="w-full rounded-lg border border-gray-300 bg-transparent py-2.5 px-4 text-gray-800 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                    @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Nút Submit --}}
                <div
                    class="md:col-span-2 flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700 mt-4">
                    <a href="{{ route('admin.customers.index') }}"
                        class="inline-flex justify-center rounded-lg border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition duration-150">
                        Hủy
                    </a>
                    <button type="submit"
                        class="inline-flex justify-center rounded-lg border border-transparent bg-brand-500 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 transition duration-150">
                        Lưu Khách Hàng
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection