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
    Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique(); 
            $table->string('phone')->nullable();

            $table->string('age');
            $table->string('image')->nullable(); 
            $table->string('service_type'); 
            $table->integer('expertise_of_service'); 
            $table->string('shift');
            $table->decimal('rating', 2, 1)->default(0);
            $table->text('feedback')->nullable(); 
            $table->boolean('is_active')->default(true);
           
            $table->timestamps();
        });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['skills', 'nid_number', 'work_shift']);
    });
}

};
