<?php

namespace App\Models;

use App\Enums\AuditStatus;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Enums\ScoreLabel;
use Database\Factories\AuditFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'industry_id',
    'business_stage',
    'goal',
    'overall_score',
    'confidence_score',
    'score_label',
    'category_scores',
    'status',
    'ip_hash',
    'user_agent',
    'completed_at',
])]
#[Hidden(['ip_hash'])]
class Audit extends Model
{
    /** @use HasFactory<AuditFactory> */
    use HasFactory, HasUuids;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => AuditStatus::Started->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'business_stage' => BusinessStage::class,
            'goal' => BusinessGoal::class,
            'overall_score' => 'decimal:2',
            'confidence_score' => 'decimal:2',
            'score_label' => ScoreLabel::class,
            'category_scores' => 'array',
            'status' => AuditStatus::class,
            'completed_at' => 'datetime',
        ];
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(AuditResponse::class);
    }

    public function lead(): HasOne
    {
        return $this->hasOne(Lead::class);
    }

    public function growthPlans(): HasMany
    {
        return $this->hasMany(GrowthPlan::class);
    }

    public function isComplete(): bool
    {
        return in_array($this->status, [AuditStatus::Completed, AuditStatus::Captured], true);
    }

    public function hasFullReport(): bool
    {
        return $this->status === AuditStatus::Captured;
    }
}
