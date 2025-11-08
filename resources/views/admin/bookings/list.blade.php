@extends('admin.layouts.app')

@section('content')
<div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
    <div x-data="{ pageName: `Booking List` }">
        <div class="mb-6 flex items-center justify-between gap-5">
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
                    <li class="text-sm text-gray-800 dark:text-white/90" x-text="pageName"></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
                Quản Lý Booking
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Quản lý tất cả các đơn đặt lịch của khách hàng.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.booking.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-3 text-sm font-medium text-white hover:bg-brand-600">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tạo Booking Mới
            </a>
        </div>
    </div>

    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative flex-1">
                <form method="GET" action="{{ route('admin.booking.list') }}">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm booking..."
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 pl-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400 pointer-events-none"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </form>
            </div>
        </div>
    </div>


    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400">STT</th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Khách Hàng
                        </th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Dịch Vụ/Sản
                            Phẩm</th>
                        <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Ngày Đặt
                        </th>
                        <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Trạng Thái
                        </th>
                        <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Thao Tác
                        </th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @forelse ($bookings as $key => $booking) --}}
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-gray-500 dark:text-gray-400">
                            <div class="mx-auto max-w-sm">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                    </path>
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-gray-800 dark:text-white">
                                    Chưa có Booking nào
                                </h3>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                    Bắt đầu bằng cách thêm booking đầu tiên của bạn hoặc chờ khách hàng đặt lịch.
                                </p>
                                <div class="mt-6 mb-2">
                                    <a href="{{ route('admin.booking.create') }}"
                                        class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Tạo Booking Mới
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    {{-- @endforelse --}}
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection