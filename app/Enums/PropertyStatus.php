<?php

namespace App\Enums;

enum PropertyStatus: string
{
    case Available   = 'available';
    case Rented      = 'rented';
    case Sold        = 'sold';
    case UnderContract = 'under_contract';
    case Maintenance = 'maintenance';
    case Archived    = 'archived';

    public function label(): string
    {
        return match($this) {
            self::Available    => 'Available',
            self::Rented       => 'Rented',
            self::Sold         => 'Sold',
            self::UnderContract => 'Under Contract',
            self::Maintenance  => 'Maintenance',
            self::Archived     => 'Archived',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Available    => 'green',
            self::Rented       => 'blue',
            self::Sold         => 'gray',
            self::UnderContract => 'yellow',
            self::Maintenance  => 'orange',
            self::Archived     => 'red',
        };
    }
}
