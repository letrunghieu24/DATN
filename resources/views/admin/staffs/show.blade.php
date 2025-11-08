@extends('admin.layouts.app')

@section('title', 'Chi tiết Nhân viên: ' . $staff->name)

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
                        href="{{ route('admin.staffs.index') }}">
                        Nhân viên
                        <svg class="stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke-width="1.2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </li>
                <li class="text-sm text-gray-800 dark:text-white/90">{{ $staff->name }}</li>
            </ol>
        </nav>
    </div>

    {{-- Tiêu đề & Nút Quay Lại --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
                Chi tiết Nhân viên
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Thông tin cá nhân và lịch sử làm việc của {{ $staff->name }}.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.staffs.index') }}"
                class="inline-flex items-center justify-center rounded-lg bg-gray-600 py-2.5 px-5 text-center text-base font-medium text-white hover:bg-gray-700 transition duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Quay lại Danh sách
            </a>
        </div>
    </div>

    {{-- Cấu trúc 2 cột --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Cột bên trái (Thông tin chính) -->
        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="border-b border-gray-200 dark:border-gray-800 p-5 md:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Thông tin cá nhân
                    </h3>
                </div>

                <div class="p-5 md:p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Họ tên -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Họ tên</p>
                            <p class="text-base font-semibold text-gray-800 dark:text-white">{{ $staff->name }}</p>
                        </div>
                        <!-- Email -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Email</p>
                            <p class="text-base text-gray-800 dark:text-white">{{ $staff->email }}</p>
                        </div>
                        <!-- Số điện thoại -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Số điện thoại</p>
                            <p class="text-base text-gray-800 dark:text-white">{{ $staff->phone ?? 'Chưa cập nhật' }}
                            </p>
                        </div>
                        <!-- Giới tính -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Giới tính</p>
                            <p class="text-base text-gray-800 dark:text-white capitalize">
                                {{ $staff->gender ?? 'Chưa cập nhật' }}</p>
                        </div>
                        <!-- Ngày sinh -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Ngày sinh</p>
                            <p class="text-base text-gray-800 dark:text-white">
                                {{ $staff->date_of_birth ? \Carbon\Carbon::parse($staff->date_of_birth)->format('d/m/Y') : 'Chưa cập nhật' }}
                            </p>
                        </div>
                        <!-- Khu vực -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Khu vực</p>
                            <p class="text-base text-gray-800 dark:text-white">
                                {{ $staff->city ? $staff->city . ', ' : '' }}{{ $staff->country ?? 'Chưa cập nhật' }}
                            </p>
                        </div>
                        <!-- Ngày tham gia -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Ngày tham gia</p>
                            <p class="text-base text-gray-800 dark:text-white">
                                {{ $staff->created_at ? $staff->created_at->format('d/m/Y H:i') : 'N/A' }}</p>
                        </div>
                        <!-- Vai trò -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Vai trò</p>
                            <p class="text-base text-gray-800 dark:text-white">
                                <span
                                    class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-400">
                                    {{ $staff->role }}
                                </span>
                            </p>
                        </div>
                        <!-- Bio -->
                        <div class="md:col-span-2">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1.5">Tiểu sử/Ghi chú</p>
                            <p class="text-base text-gray-800 dark:text-white whitespace-pre-line">
                                {{ $staff->bio ?? 'Không có ghi chú.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột bên phải (Lịch sử Booking) -->
        <div class="lg:col-span-1">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="border-b border-gray-200 dark:border-gray-800 p-5 md:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Lịch sử Lịch hẹn được giao ({{ $staff->bookingsAsStaff->count() }} lần)
                    </h3>
                </div>

                <div class="p-5 md:p-6">
                    @if($staff->bookingsAsStaff->isEmpty())
                    <div class="text-center text-gray-500 dark:text-gray-400">
                        Nhân viên này chưa được giao lịch hẹn nào.
                    </div>
                    @else
                    <ul class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach($staff->bookingsAsStaff->sortByDesc('booking_date') as $booking)
                        <li class="py-4">
                            <div class="flex justify-between items-center mb-1.5">
                                <p class="font-semibold text-gray-800 dark:text-white">
                                    {{ $booking->service->name ?? 'Dịch vụ đã bị xóa' }}
                                </p>
                                @include('admin.bookings.partials.status_badge', ['status' => $booking->status])
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Ngày: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }} lúc
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Khách hàng: {{ $booking->user->name ?? 'N/A' }}
                            </p>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection