<?php

namespace App\Services\Leads;

use App\Enums\AuditStatus;
use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Models\Audit;
use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Support\Facades\DB;

class ContactLeadService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function captureFromAudit(Audit $audit, array $data): Lead
    {
        if ($audit->lead !== null) {
            return $audit->lead;
        }

        return DB::transaction(function () use ($audit, $data): Lead {
            $lead = Lead::query()->create([
                'audit_id' => $audit->id,
                'industry_id' => $audit->industry_id,
                'name' => $data['name'],
                'email' => $data['email'],
                'whatsapp' => $data['whatsapp'] ?? null,
                'company' => $data['company'] ?? null,
                'business_stage' => $audit->business_stage,
                'goals' => $audit->goal !== null ? [$audit->goal->value] : null,
                'source' => 'audit',
                'status' => LeadStatus::New,
            ]);

            LeadActivity::query()->create([
                'lead_id' => $lead->id,
                'type' => LeadActivityType::Created,
                'body' => 'Lead captured from the audit result.',
            ]);

            LeadActivity::query()->create([
                'lead_id' => $lead->id,
                'type' => LeadActivityType::AuditCompleted,
                'body' => 'Growth audit completed. Score: '.(int) $audit->overall_score.'/100.',
            ]);

            $audit->status = AuditStatus::Captured;
            $audit->save();

            return $lead;
        });
    }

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
