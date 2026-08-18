<?php

namespace App\Models;

use Database\Factories\ScoringRuleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reserved for a future admin-configurable scoring overlay.
 *
 * The live audit engine scores from option scores, question weights, and
 * industry category overrides. GrowthScoreService does not read this model.
 */
#[Fillable([
    'audit_category_id',
    'audit_question_id',
    'audit_option_id',
    'recommendation_id',
    'name',
    'conditions',
    'score_impact',
    'is_active',
])]
class ScoringRule extends Model
{
    /** @use HasFactory<ScoringRuleFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'conditions' => 'array',
            'score_impact' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AuditCategory::class, 'audit_category_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(AuditQuestion::class, 'audit_question_id');
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(AuditOption::class, 'audit_option_id');
    }

    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class);
    }
}
