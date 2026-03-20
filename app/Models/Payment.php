<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'student_id',
        'amount',
        'type',
        'status',
        'receipt_number',
        'paid_date',
        'due_date',
        'payment_method',
        'reference',
        'period',
        'receipt_path',
        'notes',
    ];

    protected $casts = [
        'amount'    => 'decimal:2',
        'paid_date' => 'date',
        'due_date'  => 'date',
        // FIX #11 — without this cast, $payment->status->getColor() throws in Blade.
        // Also enables $payment->status->isPaid(), ->requiresAction() etc. throughout the app.
        'status'    => PaymentStatus::class,
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function isOverdue(): bool
    {
        return $this->status === PaymentStatus::PENDING
            && $this->due_date
            && $this->due_date->isPast();
    }

    public function getDaysOverdueAttribute(): int
    {
        if (! $this->isOverdue()) {
            return 0;
        }
        return now()->diffInDays($this->due_date);
    }
}