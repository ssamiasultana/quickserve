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

            // Foreign keys
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('worker_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');

            // Booking details
            $table->dateTime('booking_date'); // date & time of booking
            $table->string('status')->default('pending'); // pending, accepted, completed, cancelled
            $table->text('customer_notes')->nullable(); // special instructions
            $table->decimal('total_price', 8, 2)->nullable(); // price agreed for service
            $table->enum('payment_method', ['cash', 'online'])->default('cash'); // payment option
            $table->boolean('is_paid')->default(false); // payment status

            // Rating and feedback (after job completion)
            $table->tinyInteger('rating')->nullable(); // 1–5 stars
            $table->text('feedback')->nullable();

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
