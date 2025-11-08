@extends('admin.layouts.app')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div x-data="{ pageName: `Service Combo Add` }">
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
        <div class="mb-6">
            <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white">
                Thêm Dịch Vụ Mới
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Thêm dịch vụ mới vào hệ thống quản lý
            </p>
        </div>

        <div class="grid grid-cols-12 gap-4 md:gap-6">
            <!-- Form Section -->
            <div class="col-span-12 xl:col-span-8">
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <form action="{{ route('admin.services-combos.update', $combo->id) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        <!-- Product Name -->
                        <div>
                            <label for="name" class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">
                                Tên Combo <span class="text-red-500" style="color: red">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $combo->name) }}"
                                class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('name') border-red-500 @enderror"
                                placeholder="Nhập tên combo">
                            @error('name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>


                        <div>
                            <label for="description" class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">
                                Mô Tả Combo
                            </label>
                            <textarea id="description" name="description" rows="4"
                                class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('description') border-red-500 @enderror"
                                placeholder="Nhập mô tả combo">{{ old('description', $combo->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="price"
                                    class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">
                                    Giá <span class="text-red-500" style="color: red">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" id="price" name="price"
                                        value="{{ old('price', $combo->price) }}" step="0.01" min="0"
                                        class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 pr-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('price') border-red-500 @enderror"
                                        placeholder="0.00">
                                    <span
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                        VNĐ
                                    </span>
                                </div>
                                @error('price')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Dịch vụ trong combo
                                </label>
                                <!-- Khung lớn -->
                                <div class="border rounded-lg p-3 dark:border-gray-600 bg-gray-50 dark:bg-gray-800">
                                    <!-- Khung nhỏ chứa dịch vụ con -->
                                    <div
                                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-64 overflow-y-auto">
                                        @foreach ($services as $service)
                                            <label
                                                class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                                <input type="checkbox" name="service_ids[]" value="{{ $service->id }}"
                                                    class="mr-3 h-5 w-5 rounded border-gray-300 text-brand-500 focus:ring-0"
                                                    {{ in_array($service->id, old('service_ids', $combo->services->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                <div class="flex-1">
                                                    <span
                                                        class="text-gray-700 dark:text-white font-medium">{{ $service->name }}</span>
                                                    @if ($service->description)
                                                        <p class="text-gray-400 dark:text-gray-300 text-sm">
                                                            {{ $service->description }}</p>
                                                    @endif
                                                </div>
                                                <span
                                                    class="text-gray-500 dark:text-gray-400 text-sm">{{ number_format($service->price) }}₫</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                @error('service_ids')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="duration"
                                    class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">
                                    Thời lượng
                                </label>
                                <div class="relative">
                                    <input type="number" id="duration" name="duration"
                                        value="{{ old('duration', $combo->duration) }}" step="0.01" min="0"
                                        class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 pr-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('price') border-red-500 @enderror"
                                        placeholder="0.00">
                                    <span
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                        Phút
                                    </span>
                                </div>
                                @error('duration')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Stock and Status Row -->
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <!-- Stock Quantity -->
                                <div>
                                    <label class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">Phụ phí
                                        tóc dài/dày</label>
                                    <div x-data="{ fees: {{ json_encode(old('hair_length_fees', $combo->hairLengthFees->map(fn($f) => ['length_range' => $f->length_range, 'fee' => $f->fee])->toArray())) }} }">
                                        <template x-for="(fee, index) in fees" :key="index">
                                            <div class="flex gap-2 mb-2">
                                                <input type="text"
                                                    :name="'hair_length_fees[' + index + '][length_range]'"
                                                    x-model="fee.length_range"
                                                    class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 pr-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                                                    placeholder="Chiều dài tóc">
                                                <input type="number" :name="'hair_length_fees[' + index + '][fee]'"
                                                    x-model="fee.fee"
                                                    class="w-32 rounded-lg border border-gray-300 bg-transparent px-5 py-3 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
                                                    placeholder="Phụ phí (VNĐ)">
                                                <button type="button" @click="fees.splice(index, 1)"
                                                    class="text-red-500">Xóa</button>
                                            </div>
                                        </template>
                                        <button type="button" @click="fees.push({length_range:'',fee:''})"
                                            class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-3 text-sm font-medium text-white hover:bg-brand-600">
                                            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>Thêm mức phụ phí</button>
                                    </div>
                                    @error('stock')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div>
                                    <label for="status"
                                        class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">
                                        Trạng Thái
                                    </label>
                                    <select id="status" name="status"
                                        class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('status') border-red-500 @enderror">
                                        <option value="active"
                                            {{ old('status', $combo->status) == 'active' ? 'selected' : '' }}>Hoạt động
                                        </option>
                                        <option value="inactive"
                                            {{ old('status', $combo->status) == 'inactive' ? 'selected' : '' }}>Không hoạt
                                            động</option>
                                    </select>
                                    @error('status')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Product Images -->
                            <div>
                                <label class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white"> Hình Ảnh Sản
                                    Phẩm </label>
                                <div
                                    class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-brand-500 transition-colors">
                                    <input type="file" id="images" name="images[]" multiple accept="image/*"
                                        class="hidden" onchange="previewImages(this)"> <label for="images"
                                        class="cursor-pointer"> <svg class="mx-auto h-12 w-12 text-gray-400"
                                            stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400"> <span
                                                class="font-medium text-brand-500 hover:text-brand-400">Click để
                                                chọn</span>
                                            hoặc kéo thả hình ảnh vào đây </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF tối đa 10MB</p>
                                    </label>
                                </div>
                                <div id="imagePreview" class="mt-4 flex flex-wrap gap-2 p-2">
                                    @foreach ($combo->images as $image)
                                        <div class="relative w-20 h-20 rounded-lg border border-gray-300 bg-gray-100 flex items-center justify-center overflow-visible">
                                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                                class="w-full h-full object-cover rounded-lg">
                                            <input type="hidden" name="existing_images[]" value="{{ $image->id }}">
                                            <button type="button" onclick="removeOldImage(this, {{ $image->id }})"
                                                class="absolute top-1 right-1 z-20 bg-white/80 dark:bg-gray-800/80 text-red-500 dark:text-red-400 rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold hover:scale-110 transition-transform duration-150 shadow backdrop-blur-[2px]"
                                                style="background-color: rgba(255,255,255,0.8);">
                                                ×
                                            </button>
                                        </div>
                                    @endforeach

                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                                <a href="{{ route('admin.services-combos.index') }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">Hủy</a>
                                <button type="submit"
                                    class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-3 text-sm font-medium text-white hover:bg-brand-600">
                                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Cập nhật Combo
                                </button>
                            </div>
                    </form>
                </div>
            </div>
            <div class="mt-6"></div>
            <!-- Sidebar -->
            <div class="col-span-12 xl:col-span-4">
                <!-- Product Info Card -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6 mb-6">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
                        Thông Tin Sản Phẩm
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-brand-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Tên sản phẩm phải rõ ràng và dễ
                                hiểu</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-brand-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                </path>
                            </svg>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Giá sản phẩm phải hợp lý</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-brand-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Hình ảnh chất lượng cao</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const dt = new DataTransfer(); // global variable để giữ file mới

        function previewImages(input) {
            const preview = document.getElementById('imagePreview');

            Array.from(input.files).forEach((file) => {
                if (!file.type.startsWith('image/')) return;

                dt.items.add(file); // thêm file vào DataTransfer

                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className =
                        'relative w-20 h-20 rounded-lg border border-gray-300 bg-gray-100 flex items-center justify-center overflow-visible';


                    div.innerHTML = `
    <img src="${e.target.result}"
        class="w-full h-full object-cover rounded-lg"
        style="pointer-events: none; position: relative; z-index: 1;">
    <button type="button"
        onclick="removeImage(this, '${file.name}')"
        class="absolute top-1 right-1 text-red-500 dark:text-red-400 rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold hover:scale-110 transition-transform duration-150"
        style="z-index: 2; background-color: rgba(255,255,255,0.8);">
        ×
    </button>
`;

                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });

            // Gán lại DataTransfer cho input
            input.files = dt.files;
        }

        function removeOldImage(button, imageId) {
            // Tìm form chứa button
            const form = button.closest('form');

            // Tạo input hidden để gửi id ảnh cần xóa
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'delete_images[]';
            input.value = imageId;
            form.appendChild(input);

            // Xóa div preview
            button.parentElement.remove();
        }

        function removeNewImage(button, filename) {
            button.parentElement.remove();

            // Xóa file khỏi DataTransfer
            for (let i = 0; i < dt.items.length; i++) {
                if (dt.items[i].getAsFile().name === filename) {
                    dt.items.remove(i);
                    break;
                }
            }
            // Cập nhật input
            document.getElementById('images').files = dt.files;
        }
    </script>
@endsection
