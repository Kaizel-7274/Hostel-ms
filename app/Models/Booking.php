<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'status',
        'total_amount',
        'paid_amount',
        'notes',
    ];

    protected $casts = [
        'check_in_date'  => 'date',
        'check_out_date' => 'date',
        'total_amount'   => 'decimal:2',
        'paid_amount'    => 'decimal:2',
        // FIX #11 — without this cast, $booking->status->getColor() throws
        // "Call to a member function getColor() on string" in every Blade view.
        'status'         => BookingStatus::class,
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getBalanceAmountAttribute(): float
    {
        return (float) $this->total_amount - (float) $this->paid_amount;
    }

    public function isFullyPaid(): bool
    {
        return $this->paid_amount >= $this->total_amount;
    }

    public function getDurationMonthsAttribute(): ?int
    {
        if (! $this->check_out_date) {
            return null;
        }
        return $this->check_in_date->diffInMonths($this->check_out_date);
    }
}