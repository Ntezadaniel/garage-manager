<?php

namespace App\Enums;

enum WorkOrderStatus: string
{
    case Booked = 'booked';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Invoiced = 'invoiced';

    public function label(): string
    {
        return match ($this) {
            self::Booked => 'Booked',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::Invoiced => 'Invoiced',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Booked => 'info',
            self::InProgress => 'warning',
            self::Completed => 'success',
            self::Invoiced => 'neutral',
        };
    }
}
