<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Imports cho các Mối quan hệ (Relationships)
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Import các Model liên quan
use App\Models\Service;
use App\Models\ComboHairLengthFee; // Giả định Model này tồn tại
use App\Models\ComboImage;       // Giả định Model này tồn tại
use App\Models\Booking;         // Model Booking mới

class ServiceCombo extends Model
{
    use HasFactory;

    /**
     * ⭐ SỬA LỖI: Chỉ định đúng tên bảng chính
     * Tên bảng chứa danh sách combo của bạn là 'service_combos'
     */
    protected $table = 'service_combos';

    /**
     * Các thuộc tính có thể được gán hàng loạt (Mass Assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'duration', // Cần cho logic Booking
        'price',    // Cần cho logic Booking
        'status',
    ];

    // -----------------------------------------------------------------------
    // MỐI QUAN HỆ (RELATIONSHIPS)
    // -----------------------------------------------------------------------

    /**
     * Combo này có thể xuất hiện trong nhiều Lịch hẹn (Bookings).
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'service_combo_id');
    }

    /**
     * Các dịch vụ (Services) có trong Combo này.
     * Bảng trung gian là 'combo_service'
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'combo_service', 'combo_id', 'service_id');
    }

    /**
     * Phụ phí theo độ dài tóc của Combo này.
     */
    public function hairLengthFees(): HasMany
    {
        return $this->hasMany(ComboHairLengthFee::class, 'combo_id');
    }

    /**
     * Hình ảnh của Combo này.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ComboImage::class, 'combo_id');
    }
}