<?php

namespace App\Enums;

enum BusinessStage: string
{
    case JustStarting = 'just_starting';
    case ExistingOffline = 'existing_offline';
    case OnlineNotGrowing = 'online_not_growing';
    case Growing = 'growing';
    case Scaling = 'scaling';

    public function label(): string
    {
        return match ($this) {
            self::JustStarting => 'Just starting',
            self::ExistingOffline => 'Existing but offline',
            self::OnlineNotGrowing => 'Online but not growing',
            self::Growing => 'Growing',
            self::Scaling => 'Scaling',
        };
    }
}
