<?php

declare(strict_types=1);

namespace App\Enums;

enum ShopStatus: string
{
    case Active = 'active';
    case Paused = 'paused';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Paused => 'Paused',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'text-green-600',
            self::Paused => 'text-amber-600',
        };
    }
}
