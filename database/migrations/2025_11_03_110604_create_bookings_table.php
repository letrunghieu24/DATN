<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id(); // Cột 'id'

            // Khách hàng đặt lịch (Liên kết đến bảng users)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Nhân viên phục vụ (Liên kết đến bảng users, có thể NULL)
            $table->foreignId('staff_id')->nullable()->constrained('users')->onDelete('set null');

            // Dịch vụ đã đặt (Liên kết đến bảng services)
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');

            // Thông tin lịch hẹn
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->text('note')->nullable();

            // Trạng thái lịch hẹn
            $table->enum('status', ['pending', 'confirmed', 'serving', 'completed', 'canceled', 'no_show'])
                  ->default('pending');

            $table->timestamps(); // Cột 'created_at' và 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};