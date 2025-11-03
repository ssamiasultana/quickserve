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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Common fields
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();

            // Role types: admin, moderator, worker, customer
            $table->enum('role', ['admin', 'moderator', 'worker', 'customer'])->default('customer');

            // Worker-specific fields (optional for other roles)
            $table->text('skills')->nullable(); // example: ["electrician", "plumber"]
            $table->string('nid_number')->nullable(); // For verification
            $table->boolean('is_verified')->default(false); // Admin approval
            $table->string('work_shift')->nullable(); // "day" or "night"

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
