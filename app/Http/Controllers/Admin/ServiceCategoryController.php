<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller
{
    /**
     * Hiển thị danh sách danh mục dịch vụ.
     */
    public function index(Request $request)
    {
        $query = ServiceCategory::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $categories = $query->latest()->paginate(10);

        return view('admin.services.category.service-category-list', compact('categories'));
    }

    /**
     * Hiển thị form thêm danh mục mới.
     */
    public function create()
    {
        return view('admin.services.category.service-category-add');
    }

    /**
     * Lưu danh mục mới vào database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:service_categories,name',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        ServiceCategory::create($validated);

        return redirect()->route('admin.service-categories.index')->with('success', 'Thêm danh mục thành công!');
    }

    /**
     * Hiển thị form chỉnh sửa danh mục.
     */
    public function edit(ServiceCategory $service_category)
    {
        return view('admin.services.category.service-category-edit', [
            'category' => $service_category
        ]);
    }

    public function update(Request $request, ServiceCategory $service_category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:service_categories,name,' . $service_category->id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $service_category->update($validated);

        return redirect()->route('admin.service-categories.index')
            ->with('success', 'Cập nhật danh mục thành công!');
    }

    /**
     * Xóa danh mục.
     */
    public function destroy(ServiceCategory $serviceCategory)
    {
        $serviceCategory->delete();
        return redirect()->route('admin.service-categories.index')
            ->with('success', 'Xóa danh mục thành công.');
    }
}
