<?php

namespace App\Enums;

enum BusinessGoal: string
{
    case FirstCustomers = 'first_customers';
    case MoreLeads = 'more_leads';
    case IncreaseSales = 'increase_sales';
    case BuildPresence = 'build_presence';
    case LaunchBusiness = 'launch_business';
    case Scale = 'scale';

    public function label(): string
    {
        return match ($this) {
            self::FirstCustomers => 'Get my first customers',
            self::MoreLeads => 'Get more leads',
            self::IncreaseSales => 'Increase sales',
            self::BuildPresence => 'Build online presence',
            self::LaunchBusiness => 'Launch a new business',
            self::Scale => 'Scale',
        };
    }
}
