<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use App\Models\ServiceCombo; // ⭐ IMPORT (cho logic Combo)
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\Rule; // ⭐ IMPORT (để validate status)
use Illuminate\Support\Facades\DB; // ⭐ IMPORT (Dùng cho Transaction)

class BookingController extends Controller
{
    /**
     * 1. Hiển thị danh sách
     */
    public function index(Request $request)
    {
        // ⭐ SỬA: Tải kèm 'combos' (số nhiều)
        $query = Booking::with(['user', 'staff', 'combos', 'services']);

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('booking_date', 'desc')
                         ->orderBy('start_time', 'asc')
                         ->paginate(15);

        // Trả về view 'index.blade.php'
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * 2. Hiển thị form tạo
     */
    public function create()
    {
        $customers = User::customers()->get();
        $staffs = User::staff()->get();
        $services = Service::all(); // Lấy danh sách Dịch vụ lẻ
        $combos = ServiceCombo::all(); // Lấy danh sách Combos

        return view('admin.bookings.create', compact('customers', 'staffs', 'services', 'combos'));
    }

    /**
     * 3. Lưu lịch hẹn mới (Logic đã nâng cấp VÀ)
     */
    public function store(Request $request)
    {
        // --- 3.1: Validate dữ liệu đầu vào ---
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'staff_id' => 'required|exists:users,id',

            // ⭐ SỬA: Xóa booking_type. Giờ 2 mảng này có thể cùng tồn tại hoặc rỗng
            'service_combo_ids' => 'nullable|array',
            'service_combo_ids.*' => 'exists:service_combos,id',
            'service_ids' => 'nullable|array',
            'service_ids.*' => 'exists:services,id',

            'booking_date' => 'required|date',
            // ⭐ THÊM QUY TẮC MỚI: Giờ bắt đầu phải là 08:00 hoặc muộn hơn
            'start_time' => 'required|date_format:H:i|after_or_equal:08:00',
            'note' => 'nullable|string',
        ], [
            // ⭐ THÊM THÔNG BÁO LỖI TÙY CHỈNH
            'start_time.after_or_equal' => 'Salon chỉ mở cửa sau 8:00 sáng. Vui lòng chọn thời gian phù hợp.'
        ]);

        // ⭐ THÊM VALIDATE: Phải chọn ít nhất 1 dịch vụ hoặc 1 combo
        if (empty($request->service_ids) && empty($request->service_combo_ids)) {
             return back()->withInput()->withErrors([
                'service_ids' => 'Vui lòng chọn ít nhất một Dịch vụ hoặc một Combo.'
            ]);
        }

        // --- 3.2: Tính toán thời gian và giá (Đã nâng cấp VÀ) ---
        $duration = 0;
        $price = 0;

        // Tính tổng Combo (nếu có)
        if ($request->filled('service_combo_ids')) {
            $combos = ServiceCombo::findMany($request->service_combo_ids);
            $duration += $combos->sum('duration');
            $price += $combos->sum('price');
        }
        // Tính tổng Dịch vụ lẻ (nếu có)
        if ($request->filled('service_ids')) {
            $services = Service::findMany($request->service_ids);
            $duration += $services->sum('duration');
            $price += $services->sum('price');
        }

        // --- ⭐ SỬA LỖI LOGIC TIMEZONE ---
        $date = $request->booking_date; // e.g., '2025-11-07'
        $time = $request->start_time; // e.g., '10:00'

        // Lấy múi giờ của ứng dụng (VD: 'Asia/Ho_Chi_Minh' hoặc 'UTC' từ config/app.php)
        $appTimezone = config('app.timezone');

        // 1. Tạo $startTime bằng cách nói rõ nó thuộc múi giờ của App
        $startTime = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $time, $appTimezone);
        $endTime = $startTime->copy()->addMinutes($duration);

        // 2. Lấy giờ hiện tại CŨNG theo múi giờ của App
        $now = Carbon::now($appTimezone);
        // --- Hết phần sửa lỗi ---

        // --- 3.3: KIỂM TRA THỜI GIAN ĐÃ QUA (Sử dụng $now đã sửa) ---
        if ($startTime->lt($now)) { // lt = Less Than (nhỏ hơn)
             return back()->withInput()->withErrors([
                'start_time' => 'Thời gian đã chọn đã qua. Vui lòng chọn thời gian phù hợp.'
            ]);
        }

        // --- 3.4: KIỂM TRA XUNG ĐỘT LỊCH ---
        $isSlotAvailable = $this->checkAvailability($request->staff_id, $date, $startTime, $endTime);
        if (!$isSlotAvailable) {
            return back()->withInput()->withErrors([
                'start_time' => 'Lịch của nhân viên đã bị kẹt vào giờ này. Vui lòng chọn giờ khác.'
            ]);
        }

        // ⭐ SỬ DỤNG TRANSACTION
        DB::beginTransaction();
        try {
            // --- 3.5: Tạo Booking ---
            $booking = Booking::create([
                'user_id' => $request->user_id,
                'staff_id' => $request->staff_id,
                'booking_date' => $date,
                'start_time' => $startTime->format('H:i:s'),
                'end_time' => $endTime->format('H:i:s'),
                'total_duration' => $duration,
                'total_price' => $price,
                'note' => $request->note,
                'status' => 'confirmed',
                // Xóa 'service_combo_id'
            ]);

            // --- 3.6: Gắn (Attach) vào các bảng pivot ---
            if ($request->filled('service_ids')) {
                $booking->services()->attach($request->service_ids);
            }
            if ($request->filled('service_combo_ids')) {
                $booking->combos()->attach($request->service_combo_ids);
            }

            DB::commit(); // Hoàn tất

        } catch (\Exception $e) {
            DB::rollBack(); // Hoàn tác
            return back()->withInput()->with('error', 'Đã xảy ra lỗi khi tạo lịch hẹn: ' . $e->getMessage());
        }


        // ⭐ SỬA LỖI ROUTE: Trỏ về 'admin.booking.list' (route cũ của bạn)
        return redirect()->route('admin.booking.list')->with('success', 'Tạo lịch hẹn thành công!');
    }

    /**
     * 4. Hiển thị chi tiết
     */
    public function show($id)
    {
        // Sửa: 'combo' -> 'combos'
        $booking = Booking::with(['user', 'staff', 'combos', 'services'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * 5. Hiển thị form chỉnh sửa
     */
    public function edit($id)
    {
        $booking = Booking::with(['services', 'combos'])->findOrFail($id); // Sửa: 'combos'
        $customers = User::customers()->get();
        $staffs = User::staff()->get();
        $services = Service::all();
        $combos = ServiceCombo::all();

        // Lấy ID của các dịch vụ/combo đã chọn
        $selected_services = $booking->services->pluck('id')->toArray();
        $selected_combos = $booking->combos->pluck('id')->toArray(); // Sửa: 'combos'

        return view('admin.bookings.edit', compact('booking', 'customers', 'staffs', 'services', 'combos', 'selected_services', 'selected_combos'));
    }

    /**
     * 6. Cập nhật lịch hẹn (Đã nâng cấp VÀ)
     */
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        // --- 6.1: Validate ---
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'staff_id' => 'required|exists:users,id',

            'service_combo_ids' => 'nullable|array',
            'service_combo_ids.*' => 'exists:service_combos,id',
            'service_ids' => 'nullable|array',
            'service_ids.*' => 'exists:services,id',

            'booking_date' => 'required|date',
            'start_time' => 'required|date_format:H:i|after_or_equal:08:00',
            'status' => ['required', Rule::in(['pending', 'confirmed', 'serving', 'completed', 'canceled', 'no_show'])],
            'note' => 'nullable|string',
        ], [
            'start_time.after_or_equal' => 'Salon chỉ mở cửa sau 8:00 sáng. Vui lòng chọn thời gian phù hợp.'
        ]);

        if (empty($request->service_ids) && empty($request->service_combo_ids)) {
             return back()->withInput()->withErrors([
                'service_ids' => 'Vui lòng chọn ít nhất một Dịch vụ hoặc một Combo.'
            ]);
        }

        // --- 6.2: Tính toán thời gian/giá ---
        $duration = 0;
        $price = 0;

        if ($request->filled('service_combo_ids')) {
            $combos = ServiceCombo::findMany($request->service_combo_ids);
            $duration += $combos->sum('duration');
            $price += $combos->sum('price');
        }
        if ($request->filled('service_ids')) {
            $services = Service::findMany($request->service_ids);
            $duration += $services->sum('duration');
            $price += $services->sum('price');
        }

        $date = $request->booking_date;
        $time = $request->start_time;
        $appTimezone = config('app.timezone');
        $startTime = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $time, $appTimezone);
        $endTime = $startTime->copy()->addMinutes($duration);
        $now = Carbon::now($appTimezone);

        // --- 6.3: KIỂM TRA THỜI GIAN ĐÃ QUA ---
        $originalStartTime = Carbon::parse($booking->booking_date . ' ' . $booking->start_time, $appTimezone);

        if ($startTime != $originalStartTime) {
            if ($startTime->lt($now)) {
                return back()->withInput()->withErrors([
                    'start_time' => 'Thời gian mới đã chọn đã qua. Vui lòng chọn thời gian phù hợp.'
                ]);
            }
        }

        // --- 6.4: KIỂM TRA XUNG ĐỘT ---
        $isSlotAvailable = $this->checkAvailability($request->staff_id, $date, $startTime, $endTime, $booking->id);
        if (!$isSlotAvailable) {
            return back()->withInput()->withErrors([
                'start_time' => 'Lịch của nhân viên đã bị kẹt vào giờ này. Vui lòng chọn giờ khác.'
            ]);
        }

        // --- 6.5: Cập nhật Booking (Transaction) ---
        DB::beginTransaction();
        try {
            $booking->update([
                'user_id' => $request->user_id,
                'staff_id' => $request->staff_id,
                'booking_date' => $date,
                'start_time' => $startTime->format('H:i:s'),
                'end_time' => $endTime->format('H:i:s'),
                'total_duration' => $duration,
                'total_price' => $price,
                'note' => $request->note,
                'status' => $request->status,
                // Xóa 'service_combo_id'
            ]);

            // --- 6.6: Cập nhật bảng pivot (Sync) ---
            // sync() sẽ tự động thêm/xóa/giữ nguyên các liên kết
            $booking->services()->sync($request->service_ids ?? []);
            $booking->combos()->sync($request->service_combo_ids ?? []);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Đã xảy ra lỗi khi cập nhật lịch hẹn: ' . $e->getMessage());
        }

        // ⭐ SỬA LỖI ROUTE: Trỏ về 'admin.booking.list'
        return redirect()->route('admin.booking.list')->with('success', 'Cập nhật lịch hẹn thành công!');
    }

    /**
     * 7. Xóa (Hủy) lịch hẹn
     */
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // Cách mềm dẻo hơn là cập nhật trạng thái
        $booking->update(['status' => 'canceled']);

        // ⭐ SỬA LỖI ROUTE: Trỏ về 'admin.booking.list'
        return redirect()->route('admin.booking.list')->with('success', 'Đã hủy lịch hẹn!');
    }

    /**
     * 8. (NÂNG CAO) Hiển thị giao diện Lịch (Calendar View)
     */
    public function calendar(Request $request)
    {
        $date = $request->input('date') ? Carbon::parse($request->input('date')) : Carbon::today();
        $staffs = User::staff()->get();

        $bookings = Booking::with(['user', 'combos', 'services']) // Sửa: 'combos'
                            ->where('booking_date', $date->format('Y-m-d'))
                            ->orderBy('start_time', 'asc')
                            ->get();

        $bookingsByStaff = $bookings->groupBy('staff_id');

        return view('admin.bookings.calendar', [
            'staffs' => $staffs,
            'bookingsByStaff' => $bookingsByStaff,
            'currentDate' => $date
        ]);
    }


    /**
     * 9. (Hàm hỗ trợ) Kiểm tra xung đột lịch (Đã cải thiện)
     */
    private function checkAvailability($staff_id, $date, $startTime, $endTime, $excludeBookingId = null)
    {
        $query = Booking::where('staff_id', $staff_id)
                        ->where('booking_date', $date)
                        ->where(function($q) { // Chỉ kiểm tra các trạng thái "đang diễn ra"
                            $q->whereIn('status', ['pending', 'confirmed', 'serving']);
                        })
                        ->where(function ($q) use ($startTime, $endTime) {
                            $startString = $startTime->format('H:i:s');
                            $endString = $endTime->format('H:i:s');

                            // 1. Lịch mới bắt đầu TRONG một lịch cũ
                            $q->where(function($sub) use ($startString) {
                                $sub->where('start_time', '<', $startString)
                                    ->where('end_time', '>', $startString);
                            });
                            // 2. Lịch mới kết thúc TRONG một lịch cũ
                            $q->orWhere(function($sub) use ($endString) {
                                $sub->where('start_time', '<', $endString)
                                    ->where('end_time', '>', $endString);
                            });
                            // 3. Lịch mới BAO TRỌN một lịch cũ (hoặc bằng)
                            $q->orWhere(function($sub) use ($startString, $endString) {
                                $sub->where('start_time', '>=', $startString)
                                    ->where('end_time', '<=', $endString);
                            });
                        });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->count() == 0; // Trả về true (rảnh) nếu không tìm thấy (count == 0)
    }
}
