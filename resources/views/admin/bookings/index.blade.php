@extends('admin.layouts.app')

@section('title', 'Quản lý Đặt lịch')

@section('content')
<div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
    {{-- Breadcrumbs --}}
    <div x-data="{ pageName: `Danh sách Đặt lịch` }">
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

    {{-- Tiêu đề & Nút Thêm Mới --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
                📅 Quản Lý Đặt Lịch
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Quản lý lịch hẹn của khách hàng và nhân viên.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.booking.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-brand-500 py-2.5 px-5 text-center text-base font-medium text-white hover:bg-brand-600 transition duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tạo Lịch hẹn
            </a>
        </div>
    </div>

    {{-- Hiển thị thông báo (success/error) --}}
    @if(session('success'))
    <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-900/20 dark:text-green-400"
        role="alert">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 p-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-900/20 dark:text-red-400" role="alert">
        {{ session('error') }}
    </div>
    @endif

    {{-- Khối Lọc Trạng thái (Giữ nguyên) --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-sm font-medium text-gray-800 dark:text-white">Lọc theo trạng thái:</span>
            <a href="{{ route('admin.booking.list', ['status' => 'all']) }}"
                class="px-3 py-1 text-sm font-medium rounded-full {{ !request('status') || request('status') == 'all' ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                Tất cả
            </a>
            <a href="{{ route('admin.booking.list', ['status' => 'pending']) }}"
                class="px-3 py-1 text-sm font-medium rounded-full {{ request('status') == 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                Chờ xác nhận
            </a>
            {{-- Thêm các link filter khác (confirmed, completed, canceled) nếu bạn muốn --}}
        </div>
    </div>

    {{-- Bảng Danh sách Lịch hẹn --}}
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Khách Hàng
                        </th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Dịch Vụ /
                            Combo</th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Nhân Viên</th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Ngày hẹn</th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Tổng TG</th>
                        <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Trạng thái
                        </th>
                        <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Hành Động
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                    <tr
                        class="border-b border-gray-200 dark:border-gray-800/50 hover:bg-gray-50 dark:hover:bg-gray-900/10 transition duration-100">
                        {{-- Khách hàng --}}
                        <td class="px-5 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                            {{ $booking->user->name ?? 'N/A' }}
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $booking->user->phone ?? 'N/A' }}</p>
                        </td>

                        {{-- ⭐ SỬA: Hiển thị Combo VÀ Dịch vụ lẻ --}}
                        <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-300">
                            @if($booking->combos->isNotEmpty())
                            <ul class="list-disc list-inside">
                                @foreach($booking->combos as $combo)
                                <li class="font-semibold text-purple-600">[COMBO] {{ $combo->name }}</li>
                                @endforeach
                            </ul>
                            @endif

                            @if($booking->services->isNotEmpty())
                            <ul class="list-disc list-inside {{ $booking->combos->isNotEmpty() ? 'mt-2' : '' }}">
                                @foreach($booking->services as $service)
                                <li>{{ $service->name }}</li>
                                @endforeach
                            </ul>
                            @endif

                            @if($booking->combos->isEmpty() && $booking->services->isEmpty())
                            <span class="text-red-500">N/A</span>
                            @endif
                        </td>

                        {{-- Nhân viên --}}
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                            {{ $booking->staff->name ?? 'N/A' }}
                        </td>
                        {{-- Ngày hẹn --}}
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}
                            <p class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}</p>
                        </td>

                        {{-- Tổng thời gian --}}
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                            {{ $booking->total_duration }} phút
                        </td>

                        {{-- Trạng thái --}}
                        <td class="px-5 py-4 whitespace-nowrap text-center text-sm">
                            @include('admin.bookings.partials.status_badge', ['status' => $booking->status])
                        </td>

                        {{-- Hành động --}}
                        <td class="px-5 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="{{ route('admin.booking.show', $booking->id) }}"
                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-600 mr-3">
                                Xem
                            </a>
                            <a href="{{ route('admin.booking.edit', $booking->id) }}"
                                class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400 dark:hover:text-yellow-600 mr-3">
                                Sửa
                            </a>
                            <form action="{{ route('admin.booking.destroy', $booking->id) }}" method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Bạn có chắc chắn muốn hủy lịch hẹn này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-600">
                                    Hủy
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-6 text-center text-gray-500 dark:text-gray-400">
                            Không tìm thấy lịch hẹn nào.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Phân trang --}}
        @if ($bookings->hasPages())
        <div class="p-5 border-t border-gray-200 dark:border-gray-800">
            {{ $bookings->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
