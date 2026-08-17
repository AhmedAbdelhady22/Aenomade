<?php

namespace App\Enums;

enum BusinessStage: string
{
    case JustStarting = 'just_starting';
    case ExistingOffline = 'existing_offline';
    case OnlineNotGrowing = 'online_not_growing';
    case Growing = 'growing';
    case Scaling = 'scaling';
}
