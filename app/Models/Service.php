<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Imports cho các Mối quan hệ (Relationships)
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Import các Model liên quan
use App\Models\Booking;
use App\Models\ServiceImage;
use App\Models\ServiceCombo;
use App\Models\HairLengthFee;
use App\Models\ServiceCategory;

class Service extends Model
{
    use HasFactory;

    /**
     * Các thuộc tính có thể được gán hàng loạt (Mass Assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'service_category_id',
        'description',
        'duration', // Cột này quan trọng cho logic Booking
        'price',    // Cột này quan trọng cho logic Booking
        'status',
    ];

    // -----------------------------------------------------------------------
    // MỐI QUAN HỆ (RELATIONSHIPS)
    // -----------------------------------------------------------------------

    /**
     * ⭐ Mối quan hệ MỚI: Dịch vụ này có thể thuộc về nhiều Lịch hẹn (Bookings).
     * (Được thêm từ code phân mảnh của bạn)
     */
    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_service');
    }

    /**
     * Mối quan hệ: Một dịch vụ có nhiều hình ảnh.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ServiceImage::class);
    }

    /**
     * Mối quan hệ: Lấy hình ảnh đầu tiên (thường làm ảnh đại diện).
     */
    public function firstImage(): HasOne
    {
        return $this->hasOne(ServiceImage::class)->oldest();
    }

    /**
     * Mối quan hệ: Dịch vụ này thuộc về nhiều Combos.
     */
    public function combos(): BelongsToMany
    {
        return $this->belongsToMany(ServiceCombo::class, 'combo_service', 'service_id', 'combo_id');
    }

    /**
     * Mối quan hệ: Phụ phí theo độ dài tóc (nếu có).
     */
    public function hairLengthFees(): HasMany
    {
        return $this->hasMany(HairLengthFee::class);
    }

    /**
     * Mối quan hệ: Dịch vụ này thuộc về một Danh mục.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }
}
