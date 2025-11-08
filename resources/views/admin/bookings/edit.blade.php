@extends('admin.layouts.app')

@section('title', 'Sửa Lịch hẹn ID: ' . $booking->id)

@section('content')
<div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">

    {{-- Breadcrumbs --}}
    <div class="mb-6">
        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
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
                    <a class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
                        href="{{ route('admin.booking.list') }}">
                        Đặt lịch
                        <svg class="stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke-width="1.2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </li>
                <li class="text-sm text-gray-800 dark:text-white/90">Sửa (ID: {{ $booking->id }})</li>
            </ol>
        </nav>
    </div>

    {{-- Tiêu đề --}}
    <div class="mb-6">
        <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
            Chỉnh sửa Lịch hẹn #{{ $booking->id }}
        </h2>
    </div>

    {{-- Form Card --}}
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.booking.update', $booking->id) }}" method="POST">
            @csrf
            @method('PUT') {{-- Bắt buộc cho form Sửa --}}
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- 1. Chọn Khách hàng -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="user_id">
                            Khách hàng <span class="text-red-500">*</span>
                        </label>
                        <select name="user_id" id="user_id"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            required>
                            <option value="">-- Chọn một khách hàng --</option>
                            @foreach($customers as $customer)
                            {{-- Điền giá trị cũ (hoặc giá trị của $booking) --}}
                            <option value="{{ $customer->id }}" @if(old('user_id', $booking->user_id) == $customer->id)
                                selected @endif>
                                {{ $customer->name }} ({{ $customer->phone ?? 'N/A' }})
                            </option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 2. Chọn Nhân viên -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="staff_id">
                            Nhân viên Phục vụ <span class="text-red-500">*</span>
                        </label>
                        <select name="staff_id" id="staff_id"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            required>
                            <option value="">-- Chọn nhân viên --</option>
                            @foreach($staffs as $staff)
                            {{-- Điền giá trị cũ (hoặc giá trị của $booking) --}}
                            <option value="{{ $staff->id }}" @if(old('staff_id', $booking->staff_id) == $staff->id)
                                selected @endif>
                                {{ $staff->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('staff_id')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 3. LOẠI HÌNH ĐẶT LỊCH (Đã Xóa) -->

                    <!-- 4. CHỌN DỊCH VỤ LẺ (Luôn hiển thị) -->
                    <div class="col-span-1 md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="service_ids">
                            Chọn (nhiều) Dịch vụ Lẻ <span class="text-red-500">*</span>
                        </label>
                        <div
                            class="max-h-40 overflow-y-auto rounded-lg border border-gray-300 p-4 grid grid-cols-2 md:grid-cols-3 gap-2 dark:border-gray-700">
                            @php
                            // $selected_services (array) được truyền từ BookingController::edit
                            // Kiểm tra 'old' trước (nếu validation fail), nếu không thì dùng $selected_services
                            $old_services = old('service_ids', $selected_services);
                            @endphp
                            @foreach($services as $service)
                            <label class="flex items-center">
                                <input type="checkbox" name="service_ids[]" value="{{ $service->id }}"
                                    class="mr-2 rounded text-brand-500 focus:ring-brand-500" @if(is_array($old_services)
                                    && in_array($service->id, $old_services)) checked @endif>
                                <span>{{ $service->name }} ({{ $service->duration ?? 0 }}p)</span>
                            </label>
                            @endforeach
                        </div>
                        @error('service_ids')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 5. CHỌN COMBO (Luôn hiển thị) -->
                    <div class="col-span-1 md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                            for="service_combo_ids">
                            Chọn (nhiều) Combo
                        </label>
                        <div
                            class="max-h-40 overflow-y-auto rounded-lg border border-gray-300 p-4 grid grid-cols-2 md:grid-cols-3 gap-2 dark:border-gray-700">
                            @php
                            // $selected_combos (array) được truyền từ BookingController::edit
                            $old_combos = old('service_combo_ids', $selected_combos);
                            @endphp
                            @foreach($combos as $combo)
                            <label class="flex items-center">
                                <input type="checkbox" name="service_combo_ids[]" value="{{ $combo->id }}"
                                    class="mr-2 rounded text-brand-500 focus:ring-brand-500" @if(is_array($old_combos)
                                    && in_array($combo->id, $old_combos)) checked @endif>
                                <span>{{ $combo->name }} ({{ $combo->duration ?? 0 }}p)</span>
                            </label>
                            @endforeach
                        </div>
                        @error('service_combo_ids')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 6. Ngày đặt lịch -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="booking_date">
                            Ngày đặt <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="booking_date" id="booking_date"
                            value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            required>
                        @error('booking_date')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 7. Giờ bắt đầu -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="start_time">
                            Giờ bắt đầu <span class="text-red-500">*</span>
                        </label>
                        <input type="time" name="start_time" id="start_time"
                            value="{{ old('start_time', \Carbon\Carbon::parse($booking->start_time)->format('H:i')) }}"
                            step="1800"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            required>
                        @error('start_time')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 8. Trạng thái (CHỈ CÓ Ở FORM SỬA) -->
                    <div class="col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="status">
                            Trạng thái <span class="text-red-500">*</span>
                        </label>
                        <select name="status" id="status"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            required>
                            <option value="pending" @if(old('status', $booking->status) == 'pending') selected
                                @endif>Chờ xác nhận</option>
                            <option value="confirmed" @if(old('status', $booking->status) == 'confirmed') selected
                                @endif>Đã xác nhận</option>
                            <option value="serving" @if(old('status', $booking->status) == 'serving') selected
                                @endif>Đang phục vụ</option>
                            <option value="completed" @if(old('status', $booking->status) == 'completed') selected
                                @endif>Hoàn thành</option>
                            <option value="canceled" @if(old('status', $booking->status) == 'canceled') selected
                                @endif>Đã hủy</option>
                            <option value="no_show" @if(old('status', $booking->status) == 'no_show') selected
                                @endif>Vắng mặt</option>
                        </select>
                        @error('status')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 9. Ghi chú -->
                    <div class="col-span-1 md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="note">
                            Ghi chú (nếu có)
                        </label>
                        <textarea name="note" id="note" rows="3"
                            class="w-full rounded-lg border border-gray-300 bg-transparent p-5 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                            placeholder="Yêu cầu đặc biệt của khách hàng...">{{ old('note', $booking->note) }}</textarea>
                    </div>

                </div>
            </div>

            <!-- Nút bấm -->
            <div class="border-t border-gray-200 dark:border-gray-800 p-6">
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.booking.list') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-gray-200 py-2.5 px-5 text-center text-base font-medium text-gray-800 hover:bg-gray-300 transition duration-150 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                        Quay lại
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-brand-500 py-2.5 px-5 text-center text-base font-medium text-white hover:bg-brand-600 transition duration-150">
                        Cập nhật Lịch hẹn
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
