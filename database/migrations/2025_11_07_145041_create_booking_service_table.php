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
        Schema::create('booking_service', function (Blueprint $table) {
            $table->id();

            // Khóa ngoại đến bảng bookings
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');

            // Khóa ngoại đến bảng services
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');

            // Bạn có thể thêm các cột khác ở đây nếu cần, ví dụ:
            // $table->decimal('price', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_service');
    }
};