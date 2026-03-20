<?php

namespace App\Enums;

enum RoomStatus: string
{
    case AVAILABLE   = 'available';
    case OCCUPIED    = 'occupied';
    case MAINTENANCE = 'maintenance';

    public function getLabel(): string
    {
        return match($this) {
            self::AVAILABLE   => 'Available',
            self::OCCUPIED    => 'Occupied',
            self::MAINTENANCE => 'Under Maintenance',
        };
    }

    public function getColor(): string
    {
        return match($this) {
            self::AVAILABLE   => 'success',
            self::OCCUPIED    => 'danger',
            self::MAINTENANCE => 'warning',
        };
    }

    public function isAvailable(): bool { return $this === self::AVAILABLE; }
    public function isBookable(): bool  { return $this === self::AVAILABLE; }
}