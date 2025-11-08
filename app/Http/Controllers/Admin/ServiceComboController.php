<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceCombo;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class ServiceComboController extends Controller
{
    /**
     * Hiển thị danh sách combo
     */
    public function index(Request $request)
    {
        $query = ServiceCombo::with(['services', 'hairLengthFees', 'images']);

        // 🔍 Tìm kiếm theo tên combo
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // ⚙️ Lọc theo trạng thái (active / inactive)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ✅ Lấy danh sách combo đã lọc
        $combos = $query->latest()->get();

        $servicesCount = Service::count();
        $combosCount = ServiceCombo::count();
        $activeCombos = ServiceCombo::where('status', 'active')->count();
        $inactiveCombos = ServiceCombo::where('status', 'inactive')->count();

        return view('admin.services.service.combo.serviceCombo-list', compact(
            'combos',
            'servicesCount',
            'combosCount',
            'activeCombos',
            'inactiveCombos'
        ));
    }


    /**
     * Hiển thị form thêm combo
     */
    public function create()
    {
        // Lấy danh sách dịch vụ để chọn vào combo
        $services = Service::all();

        return view('admin.services.service.combo.serviceCombo-add', compact('services'));
    }

    /**
     * Lưu combo mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
        ]);

        // Tạo combo
        $combo = ServiceCombo::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => $request->status,
        ]);
        if ($request->has('hair_length_fees')) {
            foreach ($request->hair_length_fees as $fee) {
                $combo->hairLengthFees()->create([
                    'length_range' => $fee['length_range'],
                    'fee' => $fee['fee'],
                ]);
            }
        }
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $path = $image->store('combo', 'public'); // folder lưu ảnh combo
                $combo->images()->create([
                    'image_path' => $path,
                    'is_main' => $key === 0, // ảnh đầu tiên làm đại diện
                ]);
            }
        }


        // Gắn các dịch vụ vào combo
        $combo->services()->sync($request->service_ids);

        return redirect()->route('admin.services-combos.index')
            ->with('success', 'Tạo combo thành công.');
    }

    /**
     * Hiển thị form sửa combo
     */
    public function edit(ServiceCombo $combo)
    {
        $services = Service::all();

        // Lấy id các service đang có trong combo
        $selectedServices = $combo->services->pluck('id')->toArray();
        $combo->load('hairLengthFees');


        return view('admin.services.service.combo.serviceCombo-edit', compact('combo', 'services', 'selectedServices'));
    }

    /**
     * Cập nhật combo
     */
    public function update(Request $request, ServiceCombo $combo)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
        ]);

        $combo->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => $request->status,
        ]);
        if ($request->has('hair_length_fees')) {
            $combo->hairLengthFees()->delete();
            foreach ($request->hair_length_fees as $fee) {
                $combo->hairLengthFees()->create([
                    'length_range' => $fee['length_range'],
                    'fee' => $fee['fee'],
                ]);
            }
        }
        // Xóa những ảnh đã chọn xóa
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $id) {
                $img = $combo->images()->find($id);
                if ($img) {
                    Storage::disk('public')->delete($img->image_path);
                    $img->delete();
                }
            }
        }

        // Upload ảnh mới nếu có
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $path = $image->store('combo', 'public');
                $combo->images()->create([
                    'image_path' => $path,
                    'is_main' => false,
                ]);
            }
        }


        $combo->services()->sync($request->service_ids);

        return redirect()->route('admin.services-combos.index')
            ->with('success', 'Cập nhật combo thành công.');
    }

    /**
     * Xóa combo
     */
    public function destroy(ServiceCombo $combo)
    {
        $combo->hairLengthFees()->delete();
        $combo->services()->detach();
        $combo->delete();


        return redirect()->route('admin.services-combos.index')
            ->with('success', 'Xóa combo thành công.');
    }
}
