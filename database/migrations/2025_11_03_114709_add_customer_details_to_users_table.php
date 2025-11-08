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
        Schema::table('users', function (Blueprint $table) {

            // ⭐ ĐÃ TẮT: Cột 'gender' đã tồn tại
            // $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('email');

            // ⭐ ĐÃ TẮT: Cột 'address' CŨNG đã tồn tại (gây lỗi ở lần chạy trước)
            // $table->string('address')->nullable()->after('gender');

            // ⭐ ĐÃ TẮT: Các cột này cũng đã tồn tại
            // $table->string('city', 100)->nullable()->after('address');
            // $table->string('country', 100)->nullable()->after('city');
            // $table->text('bio')->nullable()->after('country');
            // $table->date('date_of_birth')->nullable()->after('bio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Vì file 'up' không thêm gì, file 'down' cũng không cần xóa gì
            $table->dropColumn([
                // 'gender',
                // 'address',
                // 'city',
                // 'country',
                // 'bio',
                // 'date_of_birth',
            ]);
        });
    }
};
