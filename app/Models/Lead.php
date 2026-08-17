<?php

namespace App\Models;

use App\Enums\BudgetRange;
use App\Enums\BusinessStage;
use App\Enums\LeadStatus;
use Database\Factories\LeadFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'audit_id',
    'industry_id',
    'name',
    'email',
    'phone',
    'whatsapp',
    'company',
    'website',
    'business_stage',
    'budget_range',
    'goals',
    'source',
    'status',
    'notes',
])]
class Lead extends Model
{
    /** @use HasFactory<LeadFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => LeadStatus::New->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'business_stage' => BusinessStage::class,
            'budget_range' => BudgetRange::class,
            'goals' => 'array',
            'status' => LeadStatus::class,
        ];
    }

    public function audit(): BelongsTo
    {
        return $this->belongsTo(Audit::class);
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class)->latest();
    }

    public function growthPlans(): HasMany
    {
        return $this->hasMany(GrowthPlan::class)->latest();
    }
}
