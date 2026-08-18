<?php

namespace App\Observers;

use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\LeadActivity;

class LeadObserver
{
    public function updated(Lead $lead): void
    {
        if (! $lead->wasChanged('status')) {
            return;
        }

        $original = $lead->getOriginal('status');
        $from = $original instanceof LeadStatus
            ? $original->label()
            : LeadStatus::from((string) $original)->label();

        LeadActivity::query()->create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'type' => LeadActivityType::StatusChanged,
            'body' => "Status changed from {$from} to {$lead->status?->label()}.",
        ]);
    }
}
