<?php

namespace App\Enums;

enum BudgetRange: string
{
    case Undecided = 'undecided';
    case Starter = 'starter';
    case Growth = 'growth';
    case Scale = 'scale';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Undecided => 'Not sure yet',
            self::Starter => 'Starter',
            self::Growth => 'Growth',
            self::Scale => 'Scale',
            self::Custom => 'Custom / project-based',
        };
    }
}
