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

    public function label(): string
    {
        return match ($this) {
            self::Created => 'Created',
            self::StatusChanged => 'Status changed',
            self::NoteAdded => 'Note added',
            self::EmailSent => 'Email sent',
            self::Call => 'Call',
            self::Meeting => 'Meeting',
            self::Proposal => 'Proposal',
            self::AuditCompleted => 'Audit completed',
            self::PlanCreated => 'Plan created',
        };
    }
}
