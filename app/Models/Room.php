<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'block_id',
        'room_number',
        'floor',
        'type',
        'capacity',
        'occupied',
        'status',
        'rent_per_month',
        'description',
        'has_ac',
        'has_wifi',
        'has_attached_bathroom',
        'has_wardrobe',
        'has_study_table',
    ];

    protected $casts = [
        'rent_per_month'        => 'decimal:2',
        'has_ac'                => 'boolean',
        'has_wifi'              => 'boolean',
        'has_attached_bathroom' => 'boolean',
        'has_wardrobe'          => 'boolean',
        'has_study_table'       => 'boolean',
        // FIX #11 — without this cast, $room->status->getColor() throws in every room Blade view.
        // Also makes $room->status->isAvailable(), ->isBookable() usable.
        'status'                => RoomStatus::class,
    ];

    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function activeBookings()
    {
        return $this->bookings()->whereIn('status', ['active', 'confirmed']);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === RoomStatus::AVAILABLE
            && $this->occupied < $this->capacity;
    }

    public function getAvailableSlotsAttribute(): int
    {
        return $this->capacity - $this->occupied;
    }

    public function getOccupancyPercentageAttribute(): int
    {
        return $this->capacity > 0
            ? round(($this->occupied / $this->capacity) * 100)
            : 0;
    }
}