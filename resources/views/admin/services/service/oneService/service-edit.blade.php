@extends('admin.layouts.app') @section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div x-data="{ pageName: Product Edit }">
            <div class="mb-6 flex items-center justify-between gap-5">
                <nav>
                    <ol class="flex items-center gap-2">
                        <li> <a class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
                                href="{{ route('admin.dashboard') }}"> Home <svg class="stroke-current" width="17"
                                    height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke=""
                                        stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg> </a> </li>
                        <li class="text-sm text-gray-800 dark:text-white/90" x-text="pageName"></li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="mb-6">
            <h2 class="text-title-md2 font-semibold text-gray-800 dark:text-white"> Chỉnh Sửa Dịch Vụ </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"> Chỉnh sửa thông tin dịch vụ </p>
        </div>
        <div class="grid grid-cols-12 gap-4 md:gap-6"> <!-- Form Section -->
            <div class="col-span-12 xl:col-span-8">
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <form action="{{ route('admin.services.update', $service->id) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-6"> @csrf @method('PUT') <!-- Product Name -->
                        <div> <label for="name" class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">
                                Tên Dịch Vụ <span class="text-red-500" style="color: red">*</span> </label> <input
                                type="text" id="name" name="name" value="{{ old('name', $service->name) }}"
                                class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('name') border-red-500 @enderror"
                                placeholder="Nhập tên dịch vụ"> @error('name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div> <!-- Description -->
                        <div>
                            <label for="description" class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">
                                Mô Tả Dịch Vụ
                            </label>
                            <textarea id="description" name="description" rows="4"
                                class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('description') border-red-500 @enderror"
                                placeholder="Nhập mô tả dịch vụ">{{ old('description', $service->description) }}</textarea> @error('description')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div> <!-- Price and Category -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div> <label for="price"
                                    class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white"> Giá <span
                                        class="text-red-500" style="color: red">*</span> </label>
                                <div class="relative"> <input type="number" id="price" name="price"
                                        value="{{ old('price', $service->price) }}" step="0.01" min="0"
                                        class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 pr-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('price') border-red-500 @enderror"
                                        placeholder="0.00"> <span
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">VNĐ</span>
                                </div> @error('price')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div> <label for="category"
                                    class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white"> Danh Mục <span
                                        class="text-red-500" style="color: red">*</span> </label> <select id="category"
                                    name="service_category_id"
                                    class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('category_id') border-red-500 @enderror">
                                    <option value="">Chọn danh mục</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('service_category_id', $service->service_category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }} </option>
                                    @endforeach
                                </select> @error('category_id')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div> <!-- Duration -->
                        <div> <label for="duration" class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white">
                                Thời lượng </label>
                            <div class="relative"> <input type="number" id="duration" name="duration"
                                    value="{{ old('duration', $service->duration) }}" step="0.01" min="0"
                                    class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 pr-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('duration') border-red-500 @enderror"
                                    placeholder="0.00"> <span
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">Phút</span>
                            </div> @error('duration')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div> <!-- Hair Length Fees and Status -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div> <label class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white"> Phụ phí tóc
                                    dài/dày </label>
                                <div x-data="{ fees: {{ json_encode(old('hair_length_fees', $service->hairLengthFees->map(fn($f) => ['length_range' => $f->length_range, 'fee' => $f->fee])->toArray())) }} }"> <template x-for="(fee, index) in fees" :key="index">
                                        <div class="flex gap-2 mb-2"> <input type="text"
                                                :name="'hair_length_fees[' + index + '][length_range]'"
                                                x-model="fee.length_range"
                                                class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 pr-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('price') border-red-500 @enderror"
                                                placeholder="Chiều dài tóc" class="border rounded p-2 flex-1"> <input
                                                type="number" :name="'hair_length_fees[' + index + '][fee]'"
                                                x-model="fee.fee"
                                                class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 pr-12 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('price') border-red-500 @enderror"
                                                placeholder="Phụ phí (VNĐ)" class="border rounded p-2 w-32"> <button
                                                type="button" @click="fees.splice(index, 1)">Xóa</button> </div>
                                    </template> <button type="button" @click="fees.push('')"
                                        class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-3 text-sm font-medium text-white hover:bg-brand-600">
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>Thêm mức phụ phí</button> </div>
                            </div>
                            <div>
                                <label for="status"
                                    class="mb-2.5 block text-sm font-medium text-gray-800 dark:text-white"> Trạng Thái
                                </label> <select id="status" name="status"
                                    class="w-full rounded-lg border border-gray-300 bg-transparent px-5 py-3 text-gray-800 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500 @error('status') border-red-500 @enderror">
                                    <option value="active"
                                        {{ old('status', $service->status) == 'active' ? 'selected' : '' }}>Hoạt động
                                    </option>
                                    <option value="inactive"
                                        {{ old('status', $service->status) == 'inactive' ? 'selected' : '' }}>Không hoạt
                                        động</option>
                                </select> @error('status')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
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
                                            class="font-medium text-brand-500 hover:text-brand-400">Click để chọn</span>
                                        hoặc kéo thả hình ảnh vào đây </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF tối đa 10MB</p>
                                </label>
                            </div>
                            <div id="imagePreview" class="mt-4 flex flex-wrap gap-2 p-2">
                                @foreach ($service->images as $image)
                                    <div
                                        class="relative w-20 h-20 rounded-lg border border-gray-300 bg-gray-100 flex items-center justify-center overflow-visible">
                                        <img src="{{ asset('storage/' . $image->image_path) }}"
                                            class="w-full h-full object-cover rounded-lg"
                                            style="pointer-events: none; position: relative; z-index: 1;">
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
                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end"> <a
                                href="{{ route('admin.services.index') }}"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                                Hủy </a> <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-3 text-sm font-medium text-white hover:bg-brand-600">
                                Lưu Thay Đổi </button> </div>
                    </form>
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
        onclick="removeNewImage(this, '${file.name}')"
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
