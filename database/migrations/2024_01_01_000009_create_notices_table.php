<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->enum('category', [                                      // ✅ was 'type' — blade/controller uses category
                'general', 'maintenance', 'payment',
                'rules', 'emergency', 'event'
            ])->default('general');
            $table->enum('status', ['active', 'inactive'])                 // ✅ was boolean 'is_active' — blade uses status == 'active'
                  ->default('active');
            $table->boolean('is_pinned')->default(false);                  // ✅ added — blade uses is_pinned
            $table->foreignId('admin_id')                                  // ✅ was 'created_by' — NoticeController uses admin_id
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->date('expires_at')->nullable();                        // ✅ was 'expiry_date' — blade uses expires_at
            $table->string('attachment_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notices');
    }
};
