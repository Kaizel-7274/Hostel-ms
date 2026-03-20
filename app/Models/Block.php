<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'floors',
        'gender',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function availableRooms()
    {
        return $this->rooms()->where('status', 'available');
    }

    public function occupiedRooms()
    {
        return $this->rooms()->where('status', 'occupied');
    }

    public function totalCapacity(): int
    {
        return $this->rooms()->sum('capacity');
    }

    public function occupiedCapacity(): int
    {
        return $this->rooms()->sum('occupied');
    }
}