<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'room_id',
        'title',
        'description',
        'category',
        'priority',
        'status',
        'reported_date',
        'resolved_date',
        'admin_notes',
        'preferred_time',
    ];

    protected $casts = [
        'reported_date' => 'date',
        'resolved_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function getResponseTimeAttribute(): ?int
    {
        if (! $this->resolved_date) {
            return null;
        }
        return $this->reported_date->diffInHours($this->resolved_date);
    }

    public function isOverdue(): bool
    {
        $hours = config('hostel.maintenance_settings.response_time_hours', 24);
        return $this->status === 'pending'
            && $this->reported_date->addHours($hours)->isPast();
    }
}