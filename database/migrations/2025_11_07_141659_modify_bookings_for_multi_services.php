<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // 1. Xóa cột service_id cũ
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');

            // 2. Thêm cột để liên kết với Combo (nếu khách chọn combo)
            // (Giả sử bạn có bảng 'service_combos' từ CSDL bạn cung cấp)
            $table->foreignId('service_combo_id')->nullable()->constrained('service_combos')->onDelete('set null');

            // 3. Thêm cột để lưu tổng giá trị (tính toán từ Controller)
            $table->integer('total_duration')->default(0); // Tổng thời gian (phút)
            $table->decimal('total_price', 10, 2)->default(0); // Tổng tiền
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['service_combo_id']);
            $table->dropColumn(['service_combo_id', 'total_duration', 'total_price']);

            // Thêm lại cột cũ nếu rollback
            $table->foreignId('service_id')->constrained('services');
        });
    }
};
