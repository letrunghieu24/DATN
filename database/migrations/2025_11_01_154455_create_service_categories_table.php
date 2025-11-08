<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chạy migration để tạo bảng.
     */
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('status')->default(true); // true = hiển thị, false = ẩn
            $table->timestamps();
        });
    }

    /**
     * Rollback (xóa bảng).
     */
    public function down(): void
    {
        Schema::dropIfExists('service_categories');
    }
};
