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
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->string('customer_name', 120);
            $table->string('customer_email', 150);
            $table->string('customer_phone', 30);
            $table->string('event_type', 80);
            $table->date('event_date')->index();
            $table->string('venue', 255);
            $table->unsignedInteger('guest_count');
            $table->string('menu_package', 120);
            $table->decimal('estimated_cost', 10, 2);
            $table->string('status', 30)->default('pending')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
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
