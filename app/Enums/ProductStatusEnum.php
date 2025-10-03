<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProductStatusEnum: string implements HasLabel, HasColor
{
    case IN_STOCK = 'in_stock';
    case OUT_OF_STOCK = 'sold_out';
    case DISCONTINUED = 'discontinued';
    
    public function getLabel(): string
    {
        return match($this) {
            self::IN_STOCK => 'In Stock',
            self::OUT_OF_STOCK => 'Sold Out',
            self::DISCONTINUED => 'Discontinued',
        };
    }

    public function getColor(): string
    {
        return match($this) {
            self::IN_STOCK => 'success',
            self::OUT_OF_STOCK => 'danger',
            self::DISCONTINUED => 'secondary',
        };
    }
}
