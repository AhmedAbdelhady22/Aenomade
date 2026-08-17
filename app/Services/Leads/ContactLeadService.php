<?php

namespace App\Services\Leads;

use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\LeadActivity;

class ContactLeadService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): Lead
    {
        $lead = Lead::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'website' => $data['website'] ?? null,
            'business_stage' => $data['business_stage'] ?? null,
            'notes' => $data['message'] ?? null,
            'source' => 'contact',
            'status' => LeadStatus::New,
        ]);

        LeadActivity::query()->create([
            'lead_id' => $lead->id,
            'type' => LeadActivityType::Created,
            'body' => 'Lead created from the contact form.',
        ]);

        return $lead;
    }
}
