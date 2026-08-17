<?php

namespace App\Enums;

enum GrowthPlanPhase: string
{
    case Foundation = 'foundation';
    case Acquisition = 'acquisition';
    case Conversion = 'conversion';
    case Optimization = 'optimization';
}
