<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING   = 'pending';
    case CONFIRMED = 'confirmed';
    case ACTIVE    = 'active';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function getLabel(): string
    {
        return match($this) {
            self::PENDING   => 'Pending',
            self::CONFIRMED => 'Confirmed',
            self::ACTIVE    => 'Active',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function getColor(): string
    {
        return match($this) {
            self::PENDING   => 'warning',
            self::CONFIRMED => 'primary',
            self::ACTIVE    => 'success',
            self::COMPLETED => 'secondary',
            self::CANCELLED => 'danger',
        };
    }

    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }

    public function isCancellable(): bool
    {
        return in_array($this, [self::PENDING, self::CONFIRMED]);
    }
}