@extends('admin.layouts.app')

@section('content')
<div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
    <div x-data="{ pageName: `Customer List` }">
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
                Quản Lý Khách Hàng
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Quản lý hồ sơ và lịch sử đặt lịch của khách hàng.
            </p>
        </div>

        {{-- ⭐ NÚT THÊM MỚI ⭐ --}}
        <div>
            <a href="{{ route('admin.customers.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-brand-500 py-2.5 px-5 text-center text-base font-medium text-white hover:bg-brand-600 transition duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Thêm Khách Hàng
            </a>
        </div>
        {{-- ⭐ KẾT THÚC NÚT THÊM MỚI ⭐ --}}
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


    {{-- Khối Tìm kiếm --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative flex-1">
                <form method="GET" action="{{ route('admin.customers.index') }}">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Tìm kiếm theo tên, SĐT, email..."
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

    {{-- Bảng Danh sách Khách hàng --}}
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400">ID</th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Tên Khách Hàng
                        </th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">SĐT</th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Email</th>
                        <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Khu vực</th>
                        {{-- Đã sửa --}}
                        <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Giới Tính
                        </th>
                        <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Tổng Booking
                        </th>
                        <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Hành Động
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                    <tr
                        class="border-b border-gray-200 dark:border-gray-800/50 hover:bg-gray-50 dark:hover:bg-gray-900/10 transition duration-100">
                        <td class="px-5 py-4 whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">
                            {{ $customer->id }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                            {{ $customer->name }}</td>

                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                            <span class="font-medium">{{ $customer->phone ?? 'N/A' }}</span>
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                            {{ $customer->email }}
                        </td>

                        {{-- Đã sửa cột này để hiển thị city, country --}}
                        <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-300 max-w-xs truncate">
                            {{ $customer->city ? $customer->city . ', ' : '' }}{{ $customer->country ?? 'N/A' }}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap text-sm text-center text-gray-600 dark:text-gray-300">
                            {{ ucfirst($customer->gender ?? 'N/A') }}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap text-sm text-center">
                            <span class="font-medium text-gray-800 dark:text-white">
                                {{-- Đã sửa lại: Chỉ cần $customer->bookings_count --}}
                                {{ $customer->bookings_count }}
                            </span>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-center text-sm font-medium">
                            {{-- ⭐ ĐÃ THÊM FORM XÓA ⭐ --}}
                            <a href="{{ route('admin.customers.show', $customer) }}"
                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-600 mr-3">Chi
                                tiết</a>

                            <a href="{{ route('admin.customers.edit', $customer) }}"
                                class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400 dark:hover:text-yellow-600 mr-3">Sửa</a>

                            <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-600"
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này không?');">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-6 text-center text-gray-500 dark:text-gray-400">
                            <div class="mx-auto max-w-sm">
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Chưa có khách hàng nào trong
                                    danh sách.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Phân trang --}}
        @if ($customers->hasPages())
        <div class="p-5 border-t border-gray-200 dark:border-gray-800">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
