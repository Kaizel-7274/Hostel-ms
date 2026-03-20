<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('block_id')->constrained()->onDelete('cascade');
            $table->string('room_number');
            $table->integer('floor')->default(0);                          // ✅ added
            $table->enum('type', ['single', 'double', 'triple'])           // ✅ added
                  ->default('single');
            $table->integer('capacity');
            $table->integer('occupied')->default(0);
            $table->enum('status', ['available', 'occupied', 'maintenance']) // ✅ removed 'reserved'
                  ->default('available');
            $table->decimal('rent_per_month', 8, 2);
            $table->text('description')->nullable();
            $table->boolean('has_ac')->default(false);
            $table->boolean('has_wifi')->default(false);
            $table->boolean('has_attached_bathroom')->default(false);      // ✅ was 'has_bathroom'
            $table->boolean('has_wardrobe')->default(false);               // ✅ added
            $table->boolean('has_study_table')->default(false);            // ✅ added
            // ❌ removed: has_bathroom, has_kitchen — not used anywhere
            $table->timestamps();

            $table->unique(['block_id', 'room_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
