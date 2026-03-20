<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('category')->nullable();                         // ✅ added — plumbing/electrical/furniture/cleaning/other
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])
                  ->default('medium');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled']) // ✅ was 'rejected' — controller/blade uses 'cancelled'
                  ->default('pending');
            $table->date('reported_date');
            $table->date('resolved_date')->nullable();                      // ✅ was 'completed_date' — blade uses resolved_date
            $table->text('admin_notes')->nullable();
            $table->string('preferred_time')->nullable();                   // ✅ added — student create form field
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};
