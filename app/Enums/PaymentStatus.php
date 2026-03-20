<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING   = 'pending';
    case COMPLETED = 'completed';
    case OVERDUE   = 'overdue';
    case CANCELLED = 'cancelled';

    public function getLabel(): string
    {
        return match($this) {
            self::PENDING   => 'Pending',
            self::COMPLETED => 'Completed',
            self::OVERDUE   => 'Overdue',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function getColor(): string
    {
        return match($this) {
            self::PENDING   => 'warning',
            self::COMPLETED => 'success',
            self::OVERDUE   => 'danger',
            self::CANCELLED => 'secondary',
        };
    }

    public function isOverdue(): bool      { return $this === self::OVERDUE; }
    public function isPaid(): bool         { return $this === self::COMPLETED; }
    public function requiresAction(): bool { return in_array($this, [self::PENDING, self::OVERDUE]); }
}