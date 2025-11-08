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
        Schema::create('combo_hair_length_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('combo_id')->constrained('service_combos')->onDelete('cascade');
            $table->string('length_range'); // khoảng tóc
            $table->decimal('fee', 10, 2);  // phụ phí
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('combo_hair_length_fees');
    }
};
