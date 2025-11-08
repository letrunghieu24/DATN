@extends('admin.layouts.app')

@section('title', 'Chi tiết Lịch hẹn ID: ' . $booking->id)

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
                <li class="text-sm text-gray-800 dark:text-white/90">Chi tiết (ID: {{ $booking->id }})</li>
            </ol>
        </nav>
    </div>

    {{-- Tiêu đề & Nút Quay Lại/Sửa --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
                Chi tiết Lịch hẹn #{{ $booking->id }}
            </h2>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.booking.list') }}"
                class="inline-flex items-center justify-center rounded-lg bg-gray-600 py-2.5 px-5 text-center text-base font-medium text-white hover:bg-gray-700 transition duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Quay lại
            </a>
            <a href="{{ route('admin.booking.edit', $booking->id) }}"
                class="inline-flex items-center justify-center rounded-lg bg-brand-500 py-2.5 px-5 text-center text-base font-medium text-white hover:bg-brand-600 transition duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.536L16.732 3.732z">
                    </path>
                </svg>
                Sửa
            </a>
        </div>
    </div>

    {{-- Cấu trúc 2 cột --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="border-b border-gray-200 dark:border-gray-800 p-5 md:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Thông tin Lịch hẹn
                    </h3>
                </div>

                <div class="p-5 md:p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Trạng thái</p>
                            <p class="text-base font-semibold text-gray-800 dark:text-white">
                                @include('admin.bookings.partials.status_badge', ['status' => $booking->status])
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Dịch vụ / Combo</p>
                            <div class="text-base font-semibold text-gray-800 dark:text-white">

                                {{-- Hiển thị Combo nếu có --}}
                                @if($booking->combos->isNotEmpty())
                                <span class="font-semibold text-purple-600">[COMBO]</span>
                                <ul class="list-disc list-inside ml-4">
                                    @foreach($booking->combos as $combo)
                                    <li>{{ $combo->name }}</li>
                                    @endforeach
                                </ul>
                                @endif

                                {{-- Hiển thị Dịch vụ lẻ nếu có --}}
                                @if($booking->services->isNotEmpty())
                                <span
                                    class="font-semibold text-blue-600 {{ $booking->combos->isNotEmpty() ? 'mt-2 block' : '' }}">[DỊCH
                                    VỤ LẺ]</span>
                                <ul class="list-disc list-inside ml-4">
                                    @foreach($booking->services as $service)
                                    <li>{{ $service->name }}</li>
                                    @endforeach
                                </ul>
                                @endif

                                {{-- Nếu không có cả 2 --}}
                                @if($booking->combos->isEmpty() && $booking->services->isEmpty())
                                <span class="text-red-500">Không có dịch vụ/combo</span>
                                @endif
                            </div>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Ngày hẹn</p>
                            <p class="text-base text-gray-800 dark:text-white">
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Thời gian</p>
                            <p class="text-base text-gray-800 dark:text-white">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                (Tổng: {{ $booking->total_duration }} phút)
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Tổng tiền</p>
                            <p class="text-base text-gray-800 dark:text-white">
                                {{ number_format($booking->total_price, 0, ',', '.') }} đ
                            </p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Ghi chú của Khách</p>
                            <p class="text-base text-gray-800 dark:text-white italic">
                                {{ $booking->note ?? '(Không có ghi chú)' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 flex flex-col gap-6">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="border-b border-gray-200 dark:border-gray-800 p-5 md:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Khách hàng
                    </h3>
                </div>
                <div class="p-5 md:p-6">
                    @if($booking->user)
                    <a href="{{ route('admin.customers.show', $booking->user->id) }}"
                        class="flex items-center gap-3 hover:opacity-80 transition duration-150">
                        <div class="w-12 h-12 rounded-full overflow-hidden">
                            <img src="{{ $booking->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($booking->user->name) }}"
                                alt="{{ $booking->user->name }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-white">{{ $booking->user->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $booking->user->phone }}</p>
                        </div>
                    </a>
                    @else
                    <p class="text-gray-500 dark:text-gray-400">Khách hàng không tồn tại</p>
                    @endif
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="border-b border-gray-200 dark:border-gray-800 p-5 md:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Nhân viên Phục vụ
                    </h3>
                </div>
                <div class="p-5 md:p-6">
                    @if($booking->staff)
                    <a href="{{ route('admin.staffs.show', $booking->staff->id) }}"
                        class="flex items-center gap-3 hover:opacity-80 transition duration-150">
                        <div class="w-12 h-12 rounded-full overflow-hidden">
                            <img src="{{ $booking->staff->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($booking->staff->name) }}"
                                alt="{{ $booking->staff->name }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-white">{{ $booking->staff->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nhân viên (Staff)</p>
                        </div>
                    </a>
                    @else
                    <p class="text-gray-500 dark:text-gray-400">Chưa phân công nhân viên</p>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
