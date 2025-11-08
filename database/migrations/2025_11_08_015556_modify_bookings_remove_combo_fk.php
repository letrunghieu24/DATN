<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Xóa khóa ngoại và cột service_combo_id
            $table->dropForeign(['service_combo_id']);
            $table->dropColumn('service_combo_id');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Thêm lại nếu rollback
            $table->foreignId('service_combo_id')->nullable()->constrained('service_combos');
        });
    }
};