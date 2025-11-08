<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function productCategory(Request $request)
    {
        $query = ProductCategory::query();

        // Nếu có từ khóa tìm kiếm
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $categories = $query->orderBy('id', 'desc')->paginate(10);

        // Giữ giá trị search trên phân trang
        $categories->appends($request->only('search'));

        return view('admin.products.category.category-list', compact('categories'));
    }

    public function create()
    {
        return view('admin.products.category.category-add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        ProductCategory::create($validated);

        return redirect()->route('admin.product-category.list')
            ->with('success', 'Thêm danh mục thành công!');
    }

    public function edit(ProductCategory $category)
    {
        return view('admin.products.category.category-edit', compact('category'));
    }

    public function update(Request $request, ProductCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('admin.product-category.list')
            ->with('success', 'Cập nhật danh mục thành công!');
    }

    public function destroy(ProductCategory $category)
    {
        $category->delete();

        return redirect()->route('admin.product-category.list')
            ->with('success', 'Xóa danh mục thành công!');
    }
}
