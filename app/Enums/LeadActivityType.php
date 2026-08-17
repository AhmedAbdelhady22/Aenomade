<?php

namespace App\Enums;

enum LeadActivityType: string
{
    case Created = 'created';
    case StatusChanged = 'status_changed';
    case NoteAdded = 'note_added';
    case EmailSent = 'email_sent';
    case Call = 'call';
    case Meeting = 'meeting';
    case Proposal = 'proposal';
    case AuditCompleted = 'audit_completed';
    case PlanCreated = 'plan_created';
}
