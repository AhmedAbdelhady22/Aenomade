<?php

namespace App\Enums;

enum AuditStatus: string
{
    case Started = 'started';
    case Completed = 'completed';
    case Captured = 'captured';
}
