@extends('admin.layouts.app')

@section('content')
<div class="p-4 mx-auto max-w-7xl md:p-6">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
                Quản Lý Booking Ngày {{ $date->format('d/m/Y') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Danh sách các đơn đặt lịch trong ngày, sắp xếp theo giờ.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.booking.list', ['date' => $date->copy()->subDay()->toDateString()]) }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                <span class="mr-1">←</span> Ngày trước
            </a>
            <a href="{{ route('admin.booking.list', ['date' => $date->copy()->addDay()->toDateString()]) }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                Ngày sau <span class="ml-1">→</span>
            </a>
            <a href="{{ route('admin.booking.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-3 text-sm font-medium text-white hover:bg-brand-600">
                + Đặt lịch mới
            </a>
        </div>
    </div>

    <div class="space-y-4">
        @forelse ($bookings as $booking)
        @php
        $statusColor = [
        'confirmed' => 'border-green-400 bg-green-50 dark:bg-green-950',
        'pending' => 'border-yellow-400 bg-yellow-50 dark:bg-yellow-950',
        'completed' => 'border-blue-400 bg-blue-50 dark:bg-blue-950',
        'cancelled' => 'border-red-400 bg-red-50 dark:bg-red-950',
        ][$booking->status] ?? 'border-gray-400 bg-gray-50 dark:bg-gray-950';

        $statusText = [
        'confirmed' => 'Đã xác nhận',
        'pending' => 'Chờ xác nhận',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
        ][$booking->status] ?? 'Không rõ';
        @endphp

        <div
            class="flex items-start rounded-2xl border-l-4 p-5 shadow-lg dark:shadow-xl transition duration-150 ease-in-out {{ $statusColor }}">

            {{-- Khung giờ cố định --}}
            <div class="flex-shrink-0 w-24 text-center mr-4 pt-1">
                <span
                    class="block text-2xl font-bold text-gray-800 dark:text-white">{{ $booking->booking_datetime->format('H:i') }}</span>
                <span class="block text-xs text-gray-500 dark:text-gray-400 mt-1">
                    {{ $booking->booking_datetime->diffForHumans($date->copy()->setTime(9, 0), ['parts' => 1, 'syntax' => 'long']) }}
                </span>
            </div>

            {{-- Chi tiết Booking --}}
            <div class="flex-grow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $booking->customer_name }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                    Dịch vụ: <span
                        class="font-medium text-brand-600 dark:text-brand-400">{{ $booking->service_name }}</span>
                    <span class="mx-2 text-gray-300 dark:text-gray-700">|</span>
                    Thợ: <span class="font-medium">{{ $booking->staff_name }}</span>
                </p>

                {{-- Trạng thái --}}
                <span
                    class="mt-2 inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                            @if ($booking->status === 'confirmed') bg-green-200 text-green-800 @elseif ($booking->status === 'pending') bg-yellow-200 text-yellow-800 @else bg-gray-300 text-gray-800 @endif">
                    {{ $statusText }}
                </span>
            </div>

            {{-- Actions --}}
            <div class="flex-shrink-0 ml-4 space-y-2">
                <a href="{{ route('admin.booking.edit', $booking->id) }}"
                    class="block w-full text-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    Chi tiết / Sửa
                </a>
                {{-- Form cho hành động nhanh (ví dụ: Xác nhận) --}}
                @if ($booking->status === 'pending')
                <button type="button"
                    class="block w-full text-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">
                    Xác nhận
                </button>
                @endif
            </div>
        </div>

        @empty
        <div
            class="text-center p-10 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 bg-white dark:bg-white/[0.03]">
            <p class="text-lg font-medium text-gray-500 dark:text-gray-400">Không có đơn đặt lịch nào trong ngày này.
            </p>
            <a href="{{ route('admin.booking.create') }}"
                class="mt-4 inline-block text-brand-500 hover:text-brand-600 font-medium">
                Tạo booking mới ngay.
            </a>
        </div>
        @endforelse
    </div>

</div>
@endsection