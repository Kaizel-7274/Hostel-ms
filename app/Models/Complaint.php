<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'title',
        'description',
        'category',
        'status',
        'complaint_date',
        'resolved_date',
        // FIX #10 — this was missing entirely. ComplaintController::respond() does
        // $complaint->update(['admin_response' => ...]) which silently wrote nothing
        // because admin_response was not in $fillable. Students always saw
        // "Awaiting admin response" even after an admin had replied.
        'admin_response',
        'desired_resolution',
        'is_anonymous',
    ];

    protected $casts = [
        'complaint_date' => 'date',
        'resolved_date'  => 'date',
        'is_anonymous'   => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function getResolutionTimeAttribute(): ?int
    {
        if (! $this->resolved_date) {
            return null;
        }
        return $this->complaint_date->diffInDays($this->resolved_date);
    }

    public function isOverdue(): bool
    {
        return $this->status === 'pending'
            && $this->complaint_date->addDays(7)->isPast();
    }
}