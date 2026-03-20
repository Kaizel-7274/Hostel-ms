<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['rent', 'deposit', 'fine', 'other'])     // ✅ removed 'advance','refund' — not used in views/controllers
                  ->default('rent');
            $table->enum('status', ['pending', 'completed', 'overdue', 'cancelled']) // ✅ was failed/refunded — matches PaymentStatus enum
                  ->default('pending');
            $table->string('receipt_number')->nullable();                   // ✅ added — blade uses receipt_number
            $table->date('paid_date')->nullable();                          // ✅ was 'payment_date'
            $table->date('due_date')->nullable();                           // ✅ made nullable — not always required
            $table->string('payment_method')->nullable();
            $table->string('reference')->nullable();                        // ✅ was 'transaction_id'
            $table->string('period')->nullable();                           // ✅ added — e.g. 'January 2025'
            $table->text('receipt_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
