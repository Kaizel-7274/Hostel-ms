<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->enum('category', [                                      // ✅ was room/facility/food — blade uses these values
                'noise', 'cleanliness', 'facilities',
                'safety', 'harassment', 'staff', 'other'
            ])->default('other');
            $table->enum('status', ['pending', 'under_review', 'resolved', 'dismissed']) // ✅ was 'rejected' — blade/controller uses 'dismissed'
                  ->default('pending');
            $table->date('complaint_date');
            $table->date('resolved_date')->nullable();
            $table->text('admin_response')->nullable();
            $table->text('desired_resolution')->nullable();                 // ✅ added — student create form field
            $table->boolean('is_anonymous')->default(false);               // ✅ added — student create form checkbox
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
