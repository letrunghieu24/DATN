<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth; // Thêm Auth facade để kiểm tra self-delete

class CustomerController extends Controller
{
    /**
     * Hiển thị danh sách khách hàng (index).
     */
    public function index(Request $request)
    {
        // Bắt từ khóa tìm kiếm
        $search = $request->input('search');

        // Lấy vai trò Khách hàng (sử dụng hằng số 'user' hoặc 'customer' tùy theo Model của bạn)
        $customerRole = User::ROLE_USER ?? 'user';

        // Bắt đầu query khách hàng
        $query = User::where('role', $customerRole)
            // ⭐ ĐÃ SỬA LỖI:
            // Sửa tên mối quan hệ 'bookingsAsCustomer' thành 'bookings'
            // để khớp với subquery (select * from `bookings`) đã thấy trong lỗi
            ->withCount('bookings');

        // Xử lý tìm kiếm
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('city', 'like', '%' . $search . '%')
                    ->orWhere('country', 'like', '%' . $search . '%');
            });
        }

        // Lấy dữ liệu và phân trang
        $customers = $query->orderBy('id', 'desc')->paginate(10);

        // Trả về view danh sách
        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Hiển thị form thêm mới khách hàng (create).
     */
    public function create()
    {
        return view('admin.customers.create');
    }

    /**
     * Xử lý lưu khách hàng mới vào database (store).
     */
    public function store(Request $request)
    {
        // Validate dữ liệu đầu vào
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date',
        ]);

        // Tạo khách hàng mới
        $customer = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            // Sử dụng vai trò 'user' (Khách hàng)
            'role' => User::ROLE_USER ?? 'user',
            'gender' => $request->gender, // Đã thêm cột 'gender' vào DB
            'country' => $request->country,
            'city' => $request->city,
            'date_of_birth' => $request->date_of_birth,
        ]);

        return redirect()->route('admin.customers.index')
                         ->with('success', 'Đã thêm khách hàng mới thành công: ' . $customer->name);
    }

    /**
     * Hiển thị chi tiết khách hàng (show).
     */
    public function show(User $customer)
    {
        // ⭐ ĐÃ SỬA LỖI:
        // Tải mối quan hệ 'bookings' (thay vì 'bookingsAsCustomer')
        $customer->load('bookings');

        // Kiểm tra vai trò
        if ($customer->role !== (User::ROLE_USER ?? 'user')) {
            abort(404);
        }
        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Hiển thị form chỉnh sửa thông tin khách hàng (edit).
     */
    public function edit(User $customer)
    {
        // Kiểm tra vai trò
        if ($customer->role !== (User::ROLE_USER ?? 'user')) {
            abort(404);
        }
        return view('admin.customers.edit', compact('customer'));
    }


    /**
     * Xử lý cập nhật khách hàng vào database (update).
     */
    public function update(Request $request, User $customer)
    {
        // Validate dữ liệu đầu vào
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date',
        ]);

        // Cập nhật dữ liệu
        $data = $request->only(['name', 'email', 'phone', 'gender', 'country', 'city', 'date_of_birth']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $customer->update($data);

        return redirect()->route('admin.customers.index')
                         ->with('success', 'Đã cập nhật thông tin khách hàng thành công: ' . $customer->name);
    }

    /**
     * Xóa khách hàng (destroy).
     */
    public function destroy(User $customer)
    {
        // ⭐ THÊM KIỂM TRA: Ngăn admin tự xóa mình
        if (Auth::id() == $customer->id) {
            return redirect()->route('admin.customers.index')
                             ->with('error', 'Bạn không thể tự xóa tài khoản của mình!');
        }

        // Kiểm tra vai trò (để chắc chắn chỉ xóa customer)
        if ($customer->role !== (User::ROLE_USER ?? 'user')) {
            abort(404);
        }

        $customerName = $customer->name;
        $customer->delete();

        return redirect()->route('admin.customers.index')
                         ->with('success', 'Đã xóa khách hàng ' . $customerName . ' thành công.');
    }
}