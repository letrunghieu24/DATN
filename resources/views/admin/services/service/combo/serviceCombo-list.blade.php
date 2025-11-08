@extends('admin.layouts.app')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div x-data="{ pageName: `Service List` }">
            <div class="mb-6 flex items-center justify-between gap-5">
                <nav>
                    <ol class="flex items-center gap-2">
                        <li>
                            <a class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
                                href="{{ route('admin.dashboard') }}">
                                Home
                                <svg class="stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke=""
                                        stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="text-sm text-gray-800 dark:text-white/90" x-text="pageName"></li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
                Danh Sách Dịch Vụ
            </h2>

        </div>
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Products -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 dark:bg-brand-500/20">
                    <svg class="fill-brand-500" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M8 2C8.41421 2 8.75 2.33579 8.75 2.75V3.75H15.25V2.75C15.25 2.33579 15.5858 2 16 2C16.4142 2 16.75 2.33579 16.75 2.75V3.75H18.5C19.7426 3.75 20.75 4.75736 20.75 6V9V19C20.75 20.2426 19.7426 21.25 18.5 21.25H5.5C4.25736 21.25 3.25 20.2426 3.25 19V9V6C3.25 4.75736 4.25736 3.75 5.5 3.75H7.25V2.75C7.25 2.33579 7.58579 2 8 2ZM8 5.25H5.5C5.08579 5.25 4.75 5.58579 4.75 6V8.25H19.25V6C19.25 5.58579 18.9142 5.25 18.5 5.25H16H8ZM19.25 9.75H4.75V19C4.75 19.4142 5.08579 19.75 5.5 19.75H18.5C18.9142 19.75 19.25 19.4142 19.25 19V9.75Z"
                            fill="" />
                    </svg>
                </div>
                <div class="mt-5">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Tổng Dịch Vụ</span>
                    <h4 class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">{{ $servicesCount }}</h4>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-warning-100 dark:bg-warning-500/20">
                    <svg class="fill-warning-500" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12 2l9 20H3l9-20zm0 3.84L4.5 20h15L12 5.84zM11 16h2v2h-2v-2zm0-6h2v4h-2v-4z"
                            fill="" />
                    </svg>
                </div>
                <div class="mt-5">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Tổng Combo</span>
                    <h4 class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">{{ $combosCount }}</h4>
                </div>
            </div>

            <!-- Active Products -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-100 dark:bg-success-500/20">
                    <svg class="fill-success-500" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"
                            fill="" />
                    </svg>
                </div>
                <div class="mt-5">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Đang Hoạt Động</span>
                    <h4 class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">{{ $activeCombos }}</h4>
                </div>
            </div>

            <!-- Inactive Products -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-error-100 dark:bg-error-500/20">
                    <svg class="fill-error-500" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"
                            fill="" />
                    </svg>
                </div>
                <div class="mt-5">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Không Hoạt Động</span>
                    <h4 class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">{{ $inactiveCombos }}</h4>
                </div>
            </div>
        </div>
        <!-- Bảng combo -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <!-- Search -->
            <div class="relative flex-1">
                <form method="GET" action="{{ route('admin.services-combos.index') }}">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm danh mục..."
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-5 pl-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400 pointer-events-none"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap items-center gap-3">

                <select name="status"
                    class="h-11 rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500">
                    <option value="">Trạng thái</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Không hoạt động
                    </option>
                </select>

                <button type="submit"
                    class="h-11 inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z">
                        </path>
                    </svg>
                    Lọc
                </button>
                </form>
            </div>
        </div>
        <div class="mb-6"></div>
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Combo Dịch Vụ</h3>
                <a href="{{ route('admin.services-combos.create') }}"
                    class="rounded-lg bg-brand-500 px-5 py-2 text-white hover:bg-brand-600">
                    + Thêm Combo
                </a>
            </div>
            <div class="overflow-x-auto rounded-2xl border border-gray-200 dark:border-gray-800">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-100 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-large">STT</th>
                            <th class="px-6 py-3 text-left text-sm font-large">Ảnh</th>
                            <th class="px-6 py-3 text-left text-sm font-large">Tên combo</th>
                            <th class="px-6 py-3 text-left text-sm font-large">Mô tả</th>
                            <th class="px-6 py-3 text-left text-sm font-large">Giá combo</th>
                            <th class="px-6 py-3 text-left text-sm font-large">Thời lượng</th>
                            <th class="px-6 py-3 text-left text-sm font-large">Phụ phí tóc dài/ dày</th>
                            <th class="px-6 py-3 text-left text-sm font-large">Trạng thái</th>
                            <th class="px-6 py-3 text-right text-sm font-large">Hành động</th>
                        </tr>
                    </thead>
                    <tbody x-data="{ openCombo: null }">
                        @foreach ($combos as $combo)
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    @if ($combo->images->count() > 0)
                                        <img src="{{ $combo->images->isNotEmpty() ? asset('storage/' . $combo->images->first()->image_path) : asset('images/default.png') }}"
                                            alt="Ảnh đại diện" class="w-16 h-16 object-cover rounded">
                                    @else
                                        <span>Chưa có ảnh</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <button
                                        @click="openCombo === {{ $combo->id }} ? openCombo = null : openCombo = {{ $combo->id }}"
                                        class="text-left text-brand-500 hover:underline flex items-center">
                                        {{ $combo->name }}
                                        <svg class="w-4 h-4 ml-1 transition-transform duration-200"
                                            :class="{ 'rotate-180': openCombo === {{ $combo->id }} }" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </td>
                                <td class="px-6 py-4">{{ $combo->description }}</td>
                                <td class="px-6 py-4">{{ number_format($combo->price) }}₫</td>
                                <td class="px-6 py-4">{{ $combo->duration }} phút</td>
                                <td class="px-6 py-4">
                                    @foreach ($combo->hairLengthFees as $fee)
                                        {{ $fee->length_range }}: {{ number_format($fee->fee) }}₫<br>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4">
                                    <span class="{{ $combo->status === 'active' ? 'text-green-600' : 'text-gray-500' }}">
                                        {{ ucfirst($combo->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('admin.services-combos.edit', $combo) }}"
                                            class="text-brand-500 hover:text-brand-600 text-sm font-medium">Sửa</a>
                                        <form action="{{ route('admin.services-combos.destroy', $combo) }}"
                                            method="POST" onsubmit="return confirm('Xác nhận xóa danh mục này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="color: red"
                                                class="text-red-500 hover:text-red-600 text-sm font-medium">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <tr x-show="openCombo === {{ $combo->id }}" x-transition.duration.300ms
                                class="bg-gray-50 dark:bg-gray-900">
                                <td colspan="9" class="px-6 py-2">
                                    <strong>Dịch vụ con:</strong>
                                    @forelse ($combo->services as $service)
                                        <span
                                            class="inline-block bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 px-2 py-1 rounded mr-2 mb-1">
                                            {{ $service->name }}
                                        </span>
                                    @empty
                                        <span>Chưa có dịch vụ con nào</span>
                                    @endforelse
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <script>
        function toggleDetails(id) {
            const el = document.getElementById('combo-' + id);
            el.classList.toggle('hidden');
        }
    </script>
@endsection
