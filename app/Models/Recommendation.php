<?php

namespace App\Models;

use App\Models\Concerns\OrderedActive;
use Database\Factories\RecommendationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'audit_category_id',
    'service_id',
    'title',
    'summary',
    'body',
    'min_score',
    'max_score',
    'impact',
    'urgency',
    'effort',
    'is_active',
    'sort_order',
])]
class Recommendation extends Model
{
    /** @use HasFactory<RecommendationFactory> */
    use HasFactory, OrderedActive;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'impact' => 5,
        'urgency' => 5,
        'effort' => 5,
        'is_active' => true,
        'sort_order' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AuditCategory::class, 'audit_category_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scoringRules(): HasMany
    {
        return $this->hasMany(ScoringRule::class);
    }

    public function growthPlanItems(): HasMany
    {
        return $this->hasMany(GrowthPlanItem::class);
    }
}
