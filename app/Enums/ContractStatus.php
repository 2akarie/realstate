<?php

namespace App\Enums;

enum ContractStatus: string
{
    // Rental
    case Active     = 'active';
    case Expired    = 'expired';
    case Terminated = 'terminated';
    case Renewed    = 'renewed';
    // Sales
    case Completed  = 'completed';
    case Cancelled  = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Active     => 'Active',
            self::Expired    => 'Expired',
            self::Terminated => 'Terminated',
            self::Renewed    => 'Renewed',
            self::Completed  => 'Completed',
            self::Cancelled  => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Active     => 'green',
            self::Expired    => 'yellow',
            self::Terminated => 'red',
            self::Renewed    => 'blue',
            self::Completed  => 'gray',
            self::Cancelled  => 'red',
        };
    }
}
