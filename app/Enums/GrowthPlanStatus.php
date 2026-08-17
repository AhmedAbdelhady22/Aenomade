<?php

namespace App\Enums;

enum GrowthPlanStatus: string
{
    case Draft = 'draft';
    case Generated = 'generated';
    case Submitted = 'submitted';
}
