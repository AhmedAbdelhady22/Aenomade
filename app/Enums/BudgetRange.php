<?php

namespace App\Enums;

enum BudgetRange: string
{
    case Undecided = 'undecided';
    case Starter = 'starter';
    case Growth = 'growth';
    case Scale = 'scale';
    case Custom = 'custom';
}
