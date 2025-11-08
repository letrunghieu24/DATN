<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// BỔ SUNG: Cho Local Scope
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

// BỔ SUNG: Cho Relationship
use App\Models\Booking;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    const ROLE_ADMIN = 'admin';
    const ROLE_USER = 'user'; // Khách hàng
    const ROLE_STAFF = 'staff'; // Thợ/Nhân viên

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'bio',
        'country',
        'city',
        'avatar',
        'date_of_birth',
        // 'is_active', // (Đúng) Đã xóa vì không có trong DB
        'gender',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    // -----------------------------------------------------------------------
    // PHẦN LOCAL SCOPE
    // -----------------------------------------------------------------------

    public function scopeCustomers(Builder $query): void
    {
        $query->where('role', self::ROLE_USER);
    }

    public function scopeStaff(Builder $query): void
    {
        $query->where('role', self::ROLE_STAFF);
    }

    // -----------------------------------------------------------------------
    // RELATIONSHIPS (QUAN HỆ)
    // -----------------------------------------------------------------------

    /**
     * Mối quan hệ: Một User (Khách hàng) có nhiều Bookings.
     * Tên này khớp với 'withCount('bookings')' trong CustomerController.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    /**
     * ⭐ ĐÃ SỬA: Đổi tên 'assignedBookings' thành 'bookingsAsStaff'
     * Tên này PHẢI KHỚP với 'withCount('bookingsAsStaff')' trong StaffController
     * để khắc phục lỗi 'BadMethodCallException'.
     */
    public function bookingsAsStaff(): HasMany
    {
        return $this->hasMany(Booking::class, 'staff_id');
    }
}