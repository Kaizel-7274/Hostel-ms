<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('student_id')->unique();
            $table->string('course');
            $table->string('year');
            $table->enum('gender', ['male', 'female'])->nullable();        // ✅ added
            $table->date('date_of_birth');
            $table->string('address');
            $table->string('emergency_contact_name');
            $table->string('emergency_contact_phone');
            $table->string('id_card_number')->unique();
            $table->string('id_card_path')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])    // ✅ was 'graduated' — controller uses 'suspended'
                  ->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
