<?php

namespace App\Enums;

enum ListingType: string
{
    case ForRent = 'for_rent';
    case ForSale = 'for_sale';

    public function label(): string
    {
        return match($this) {
            self::ForRent => 'For Rent',
            self::ForSale => 'For Sale',
        };
    }
}
