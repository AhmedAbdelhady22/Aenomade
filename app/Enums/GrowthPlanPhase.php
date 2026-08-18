<?php

namespace App\Enums;

enum GrowthPlanPhase: string
{
    case Foundation = 'foundation';
    case Acquisition = 'acquisition';
    case Conversion = 'conversion';
    case Optimization = 'optimization';

    public function label(): string
    {
        return match ($this) {
            self::Foundation => 'Foundation',
            self::Acquisition => 'Acquisition',
            self::Conversion => 'Conversion',
            self::Optimization => 'Optimization',
        };
    }

    public function headline(): string
    {
        return strtoupper($this->label());
    }
}
