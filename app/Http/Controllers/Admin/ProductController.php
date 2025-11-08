<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\ProductCategory;
use App\Models\Product;


class ProductController extends Controller
{
    public function product(Request $request)
    {
        // Các bộ lọc
        $search = $request->input('search');
        $category = $request->input('category_id');
        $brand = $request->input('brand');
        $status = $request->input('status');
        $stock = $request->input('stock');

        // Query cơ bản
        $query = Product::query()->with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('stock')) {
            if ($request->stock === 'in') {
                $query->where('stock', '>', 0);
            } elseif ($request->stock === 'low') {
                $query->where('stock', '<', 10)->where('stock', '>', 0);
            } elseif ($request->stock === 'out') {
                $query->where('stock', 0);
            }
        }

        $products = $query->latest()->paginate(10)->withQueryString();


        // Dữ liệu thống kê
        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'active')->count();
        $inactiveProducts = Product::where('status', 'inactive')->count();
        $lowStockProducts = Product::where('stock', '<=', 5)->where('stock', '>', 0)->count();

        // Danh mục để fill filter
        $categories = ProductCategory::all();
        $brands = Product::select('brand')
            ->distinct()
            ->whereNotNull('brand')
            ->get()
            ->pluck('brand'); // Lấy ra collection chỉ có tên brand


        return view('admin.products.product.product-list', compact(
            'products',
            'categories',
            'brands',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'lowStockProducts'
        ));
    }

    public function create()
    {
        $categories = ProductCategory::all();
        return view('admin.products.product.product-add', compact('categories'));
    }

    /**
     * Lưu sản phẩm mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255',
            'category_id' => 'required|integer',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|string',
            'brand' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Xử lý upload ảnh nếu có
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        }

        // Tự sinh code/SKU nếu không nhập hoặc để trống
        if (empty($validated['sku'])) {
            do {
                $validated['sku'] = 'PRD-' . strtoupper(Str::random(6));
            } while (Product::where('sku', $validated['sku'])->exists());
        }

        Product::create($validated);

        return redirect()->route('admin.product-list')->with('success', 'Thêm sản phẩm thành công.');
    }

    // /**
    //  * Form chỉnh sửa
    //  */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = ProductCategory::all();

        return view('admin.products.product.product-edit', compact('product', 'categories'));
    }

    // /**
    //  * Cập nhật sản phẩm
    //  */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|string',
            'brand' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        }


        $product->update($validated);

        return redirect()->route('admin.product-list')->with('success', 'Cập nhật sản phẩm thành công.');
    }

    // /**
    //  * Xóa sản phẩm
    //  */
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.product-list')->with('success', 'Đã xóa sản phẩm.');
    }
}
