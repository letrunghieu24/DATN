@extends('admin.layouts.app')

@section('title', 'Sửa Nhân viên: ' . $staff->name)

@section('content')
<div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
    {{-- Breadcrumbs --}}
    <div class="mb-6">
        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class"inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
                        href="{{ route('admin.dashboard') }}">
                        Home
                        <svg class="stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke-width="1.2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </li>
                <li>
                    <a class"inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
                        href="{{ route('admin.staffs.index') }}">
                        Nhân viên
                        <svg class="stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke-width="1.2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </li>
                <li class="text-sm text-gray-800 dark:text-white/90">Sửa: {{ $staff->name }}</li>
            </ol>
        </nav>
    </div>

    {{-- Tiêu đề --}}
    <div class="mb-6">
        <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
            Chỉnh sửa thông tin Nhân viên
        </h2>
    </div>

    {{-- Form Card --}}
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.staffs.update', $staff->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Tên Nhân viên -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Họ tên <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $staff->name) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            required>
                        @error('name')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email <span
                                class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $staff->email) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            required>
                        @error('email')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mật khẩu -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mật khẩu mới</label>
                        <input type="password" name="password"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            placeholder="Để trống nếu không muốn thay đổi">
                        @error('password')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Xác nhận Mật khẩu -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Xác nhận mật khẩu
                            mới</label>
                        <input type="password" name="password_confirmation"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            placeholder="Để trống nếu không muốn thay đổi">
                    </div>

                    <!-- Số điện thoại -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Số điện
                            thoại</label>
                        <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500">
                    </div>

                    <!-- Giới tính -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Giới tính</label>
                        <select name="gender"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500">
                            <option value="">Chọn giới tính</option>
                            <option value="male" @if(old('gender', $staff->gender) == 'male') selected @endif>Male
                            </option>
                            <option value="female" @if(old('gender', $staff->gender) == 'female') selected @endif>Female
                            </option>
                            <option value="other" @if(old('gender', $staff->gender) == 'other') selected @endif>Other
                            </option>
                        </select>
                    </div>

                    <!-- Ngày sinh -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ngày sinh</label>
                        <input type="date" name="date_of_birth"
                            value="{{ old('date_of_birth', $staff->date_of_birth) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500">
                    </div>

                    <!-- Địa chỉ (City/Country) -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Thành phố</label>
                        <input type="text" name="city" value="{{ old('city', $staff->city) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500">
                    </div>

                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Quốc gia</label>
                        <input type="text" name="country" value="{{ old('country', $staff->country) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500">
                    </div>

                    <!-- Bio (Tiểu sử/Kinh nghiệm) -->
                    <div class="col-span-1 md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tiểu sử/Ghi
                            chú</label>
                        <textarea name="bio" rows="4"
                            class="w-full rounded-lg border border-gray-300 bg-transparent p-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            placeholder="Nhập kinh nghiệm hoặc ghi chú về nhân viên này...">{{ old('bio', $staff->bio) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Nút bấm -->
            <div class="border-t border-gray-200 dark:border-gray-800 p-6">
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.staffs.index') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-gray-200 py-2.5 px-5 text-center text-base font-medium text-gray-800 hover:bg-gray-300 transition duration-150 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                        Quay lại
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-brand-500 py-2.5 px-5 text-center text-base font-medium text-white hover:bg-brand-600 transition duration-150">
                        Cập nhật
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection