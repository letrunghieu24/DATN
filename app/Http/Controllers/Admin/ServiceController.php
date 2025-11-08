<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\ServiceCombo;

class ServiceController extends Controller
{
    /**
     * Hiển thị danh sách dịch vụ đơn
     */
    public function index(Request $request)
    {
        $query = Service::with('category', 'images')
            ->where('is_combo', false);

        // Tìm kiếm theo tên
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        // Lọc theo danh mục
        if ($categoryId = $request->input('category_id')) {
            $query->where('service_category_id', $categoryId);
        }

        if ($maxPrice = $request->input('max_price')) {
            $query->where('price', '<=', $maxPrice);
        }

        // Lọc theo trạng thái
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $totalServices = Service::where('is_combo', false)->count(); // Tổng dịch vụ đơn
        $totalCombos = ServiceCombo::count();
        // Tổng combo
        $activeCount = Service::where('status', 'active')->count();  // Dịch vụ đang hoạt động
        $inactiveCount = Service::where('status', 'inactive')->count(); // Dịch vụ không hoạt động

        $singleServices  = $query->latest()->paginate(10);
        $combos = Service::with('services', 'images')
            ->where('is_combo', true)
            ->latest()
            ->paginate(10);
        $categories = ServiceCategory::all();

        return view('admin.services.service.oneService.service-list', compact(
            'singleServices',
            'categories',
            'totalServices',
            'totalCombos',
            'activeCount',
            'inactiveCount'
        ));
    }

    /**
     * Form tạo dịch vụ mới
     */
    public function create()
    {
        $categories = ServiceCategory::all();
        return view('admin.services.service.oneService.service-add', compact('categories'));
    }

    /**
     * Lưu dịch vụ mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255|unique:services,name',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $service = Service::create([
            'service_category_id' => $request->service_category_id,
            'name' => $request->name,
            'description' => $request->description,
            'duration' => $request->duration,
            'price' => $request->price,
            'status' => $request->status,
            'is_combo' => false,
        ]);

        // Lưu album ảnh
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $path = $image->store('services', 'public');
                ServiceImage::create([
                    'service_id' => $service->id,
                    'image_path' => $path,
                    'is_main' => $key === 0, // Ảnh đầu tiên là ảnh đại diện
                ]);
            }
        }
        if ($request->has('hair_length_fees')) {
            foreach ($request->hair_length_fees as $fee) {
                $service->hairLengthFees()->create([
                    'length_range' => $fee['length_range'],
                    'fee' => $fee['fee'],
                ]);
            }
        }

        return redirect()->route('admin.services.index')->with('success', 'Thêm dịch vụ thành công.');
    }

    /**
     * Form chỉnh sửa
     */
    public function edit(Service $service)
    {
        $categories = ServiceCategory::all();
        $service->load('images', 'hairLengthFees');
        return view('admin.services.service.oneService.service-edit', compact('service', 'categories'));
    }

    /**
     * Cập nhật dịch vụ
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255|unique:services,name,' . $service->id,
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $service->update($request->only([
            'service_category_id',
            'name',
            'description',
            'duration',
            'price',
            'status'
        ]));

        // Xóa ảnh cũ đã chọn
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = $service->images()->find($imageId);
                if ($image) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                }
            }
        }


        // Upload ảnh mới nếu có
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $path = $image->store('services', 'public');
                ServiceImage::create([
                    'service_id' => $service->id,
                    'image_path' => $path,
                    'is_main' => false,
                ]);
            }
        }

        // Cập nhật phụ phí tóc dài
        if ($request->has('hair_length_fees')) {
            $service->hairLengthFees()->delete();
            foreach ($request->hair_length_fees as $fee) {
                $service->hairLengthFees()->create([
                    'length_range' => $fee['length_range'],
                    'fee' => $fee['fee'],
                ]);
            }
        }
        return redirect()->route('admin.services.index')->with('success', 'Cập nhật dịch vụ thành công.');
    }


    /**
     * Xóa dịch vụ
     */
    public function destroy(Service $service)
    {
        // Xóa ảnh trong storage
        foreach ($service->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Xóa dịch vụ thành công.');
    }
}
