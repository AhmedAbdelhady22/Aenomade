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
}
