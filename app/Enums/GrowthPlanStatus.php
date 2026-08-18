<?php

namespace App\Enums;

enum GrowthPlanStatus: string
{
    case Draft = 'draft';
    case Generated = 'generated';
    case Submitted = 'submitted';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Generated => 'Generated',
            self::Submitted => 'Submitted',
        };
    }
}
