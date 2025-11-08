<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Import các Model liên quan
use App\Models\User;
use App\Models\Service;
use App\Models\ServiceCombo;

class Booking extends Model
{
    use HasFactory;

    /**
     * Các thuộc tính có thể được gán hàng loạt (Mass Assignable).
     *
     * ⭐ SỬA LẠI $fillable (Xóa service_combo_id)
     */
    protected $fillable = [
        'user_id',
        'staff_id',
        'booking_date',
        'start_time',
        'end_time',
        'note',
        'status',
        // 'service_combo_id', // <-- Đã xóa sau khi nâng cấp DB
        'total_duration',
        'total_price'
    ];

    /**
     * Chuyển đổi (cast) kiểu dữ liệu cho các thuộc tính.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'booking_date' => 'date',
    ];

    // -----------------------------------------------------------------------
    // MỐI QUAN HỆ (RELATIONSHIPS)
    // -----------------------------------------------------------------------

    /**
     * Lịch hẹn này thuộc về một KHÁCH HÀNG (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Lịch hẹn này được thực hiện bởi một NHÂN VIÊN (User).
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    /**
     * ⭐ MỐI QUAN HỆ BỊ THIẾU (GÂY LỖI)
     * Mối quan hệ nếu booking này là 1 (hoặc nhiều) COMBO.
     */
    public function combos(): BelongsToMany
    {
        // 'booking_service_combo' là tên bảng trung gian (pivot)
        return $this->belongsToMany(ServiceCombo::class, 'booking_service_combo');
    }

    /**
     * Mối quan hệ nếu booking này là NHIỀU DỊCH VỤ LẺ.
     * (Giữ nguyên)
     */
    public function services(): BelongsToMany
    {
        // 'booking_service' là tên bảng trung gian (pivot)
        return $this->belongsToMany(Service::class, 'booking_service');
    }
}
