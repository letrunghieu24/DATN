<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_service_combo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('service_combo_id')->constrained('service_combos')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_service_combo');
    }
};
