@extends('admin.layouts.app')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div x-data="{ pageName: `Category List` }">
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

        <!-- Header -->
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
                    Quản Lý Danh Mục Dịch Vụ
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Quản lý tất cả danh mục dịch vụ trong hệ thống
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.service-categories.create') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-3 text-sm font-medium text-white hover:bg-brand-600">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Thêm Danh Mục
                </a>
            </div>
        </div>

        <!-- Search -->
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative flex-1">
                    <form method="GET" action="{{ route('admin.service-categories.index') }}">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Tìm kiếm danh mục..."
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


        <!-- Categories Table -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="overflow-x-auto">
                <table class="w-full" x-data="{
                    sort: { key: 'id', asc: true },
                    sortBy(column) {
                        if (this.sort.key === column) {
                            this.sort.asc = !this.sort.asc;
                        } else {
                            this.sort.key = column;
                            this.sort.asc = true;
                        }

                        // Lấy lại toàn bộ hàng trong tbody
                        let rows = [...$el.querySelectorAll('tbody tr')];

                        // Sắp xếp
                        rows.sort((a, b) => {
                            let valA = a.querySelector(`td[data-key='${this.sort.key}']`)?.innerText.trim() ?? '';
                            let valB = b.querySelector(`td[data-key='${this.sort.key}']`)?.innerText.trim() ?? '';

                            valA = String(valA);
                            valB = String(valB);

                            const isNumeric = !isNaN(valA) && !isNaN(valB);
                            if (isNumeric) {
                                return this.sort.asc ? Number(valA) - Number(valB) : Number(valB) - Number(valA);
                            }

                            return this.sort.asc ?
                                valA.localeCompare(valB, undefined, { numeric: true }) :
                                valB.localeCompare(valA, undefined, { numeric: true });
                        });

                        // Gắn lại vào tbody
                        let tbody = $el.querySelector('tbody');
                        rows.forEach(row => tbody.appendChild(row));
                    }
                }">
                    <thead class="border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="cursor-pointer px-5 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400"
                                @click="sortBy('id')">
                                <div class="flex items-center gap-3">
                                    <p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">
                                        STT
                                    </p>
                                    <span class="flex flex-col gap-0.5">
                                        <!-- Mũi tên lên -->
                                        <svg :class="sort.key === 'id' && sort.asc ? 'text-gray-500 dark:text-gray-400' :
                                            'text-gray-300 dark:text-gray-400/50'"
                                            width="8" height="5" viewBox="0 0 8 5" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M4.40962 0.585167C4.21057 0.300808 3.78943 0.300807 3.59038 0.585166L1.05071 4.21327C0.81874 4.54466 1.05582 5 1.46033 5H6.53967C6.94418 5 7.18126 4.54466 6.94929 4.21327L4.40962 0.585167Z"
                                                fill="currentColor"></path>
                                        </svg>

                                        <!-- Mũi tên xuống -->
                                        <svg :class="sort.key === 'id' && !sort.asc ? 'text-gray-500 dark:text-gray-400' :
                                            'text-gray-300 dark:text-gray-400/50'"
                                            width="8" height="5" viewBox="0 0 8 5" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M4.40962 4.41483C4.21057 4.69919 3.78943 4.69919 3.59038 4.41483L1.05071 0.786732C0.81874 0.455343 1.05582 0 1.46033 0H6.53967C6.94418 0 7.18126 0.455342 6.94929 0.786731L4.40962 4.41483Z"
                                                fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </div>
                            </th>

                            <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Tên Danh Mục
                            </th>
                            <th class="px-5 py-4 text-left text-sm font-medium text-gray-800 dark:text-white">Mô tả</th>
                            <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Ngày Tạo
                            </th>
                            <th class="px-5 py-4 text-center text-sm font-medium text-gray-800 dark:text-white">Thao Tác
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $key => $category)
                            <tr
                                class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td data-key="id" class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $key + 1 }}</td>
                                <td class="px-5 py-4 text-sm font-medium text-gray-800 dark:text-white">
                                    {{ $category->name }}</td>
                                <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $category->description ?? '—' }}</td>
                                <td class="px-5 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    {{ $category->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('admin.service-categories.edit', $category->id) }}"
                                            class="text-brand-500 hover:text-brand-600 text-sm font-medium">Sửa</a>
                                        <form action="{{ route('admin.service-categories.destroy', $category->id) }}"
                                            method="POST" onsubmit="return confirm('Xác nhận xóa danh mục này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="color: red"
                                                class="text-red-500 hover:text-red-600 text-sm font-medium">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-6 text-center text-gray-500 dark:text-gray-400">
                                    <div class="mx-auto max-w-sm">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                        <h3 class="mt-4 text-lg font-medium text-gray-800 dark:text-white">
                                            Chưa có danh mục nào
                                        </h3>
                                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                            Bắt đầu bằng cách thêm danh mục đầu tiên của bạn.
                                        </p>
                                        <div class="mt-6 mb-2">
                                            <a href="{{ route('admin.service-categories.create') }}"
                                                class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">
                                                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                                Thêm Danh Mục
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
