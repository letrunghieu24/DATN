<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- Đảm bảo bạn đã import Model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // <-- Sử dụng Hash facade
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth; // <-- Import Auth để kiểm tra xóa

class StaffController extends Controller
{
    /**
     * Hiển thị danh sách Thợ.
     */
    public function index(Request $request)
    {
        // Sử dụng Scope 'staff()' đã tạo trong Model User
        // ⭐ SỬA LỖI: Thêm withCount để đếm số lịch hẹn được giao
        $query = User::staff()
                    ->withCount(['bookingsAsStaff as assigned_bookings_count']);

        // Xử lý Tìm kiếm
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $staffs = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.staffs.index', [
            'staffs' => $staffs,
            'page' => 'staff-list'
        ]);
    }

    /**
     * Hiển thị form tạo Thợ mới.
     */
    public function create()
    {
        return view('admin.staffs.create', [
            'page' => 'staff-list'
        ]);
    }

    /**
     * Lưu Thợ mới vào DB.
     */
    public function store(Request $request)
    {
        // ⭐ SỬA LỖI: Thêm các trường (gender, country, city, bio...) và xóa 'is_active'
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date',
            'bio' => 'nullable|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password), // Dùng Hash::make()
            'role' => User::ROLE_STAFF, // <-- Gán Role
            'gender' => $request->gender,
            'country' => $request->country,
            'city' => $request->city,
            'date_of_birth' => $request->date_of_birth,
            'bio' => $request->bio,
            // 'is_active' => $request->boolean('is_active', true), // <-- XÓA VÌ KHÔNG CÓ CỘT
        ]);

        return redirect()->route('admin.staffs.index')->with('success', 'Đã thêm Thợ mới thành công!');
    }

    /**
     * Hiển thị form chỉnh sửa.
     */
    public function edit(User $staff) // Laravel tự động tìm User (thợ)
    {
        // Kiểm tra đúng vai trò
        if (!$staff->isStaff()) {
            abort(404);
        }

        return view('admin.staffs.edit', [
            'staff' => $staff,
            'page' => 'staff-list'
        ]);
    }

    /**
     * Cập nhật thông tin Thợ.
     */
    public function update(Request $request, User $staff)
    {
        // Kiểm tra đúng vai trò
        if (!$staff->isStaff()) {
            abort(404);
        }

        // ⭐ SỬA LỖI: Thêm các trường và xóa 'is_active'
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($staff->id)],
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date',
            'bio' => 'nullable|string',
        ]);

        // Cập nhật dữ liệu
        $data = $request->only(['name', 'email', 'phone', 'gender', 'country', 'city', 'date_of_birth', 'bio']);

        // Chỉ cập nhật mật khẩu nếu được nhập
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // 'is_active' => $request->boolean('is_active'), // <-- XÓA VÌ KHÔNG CÓ CỘT

        $staff->update($data);

        return redirect()->route('admin.staffs.index')->with('success', 'Cập nhật thông tin Thợ thành công!');
    }

    /**
     * Xóa Thợ.
     */
    public function destroy(User $staff)
    {
        // Kiểm tra đúng vai trò
        if (!$staff->isStaff()) {
            abort(404);
        }

        // ⭐ THÊM: Kiểm tra admin tự xóa
        if (Auth::id() == $staff->id) {
             return redirect()->route('admin.staffs.index')
                         ->with('error', 'Bạn không thể tự xóa tài khoản của mình!');
        }

        $staffName = $staff->name;
        $staff->delete();

        return redirect()->route('admin.staffs.index')->with('success', 'Đã xóa Thợ ' . $staffName . ' thành công!');
    }

    /**
     * Hiển thị chi tiết nhân viên (show).
     * ⭐ THÊM MỚI
     */
    public function show(User $staff)
    {
        // Kiểm tra đúng vai trò
        if (!$staff->isStaff()) {
            abort(404);
        }

        // Tải mối quan hệ bookingAsStaff để xem lịch sử
        $staff->load('bookingsAsStaff');

        return view('admin.staffs.show', [
            'staff' => $staff,
            'page' => 'staff-list'
        ]);
    }
}