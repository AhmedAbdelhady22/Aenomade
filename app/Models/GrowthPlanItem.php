<?php

namespace App\Models;

use App\Enums\GrowthPlanPhase;
use Database\Factories\GrowthPlanItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'growth_plan_id',
    'service_id',
    'recommendation_id',
    'phase',
    'title',
    'description',
    'sort_order',
])]
class GrowthPlanItem extends Model
{
    /** @use HasFactory<GrowthPlanItemFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'sort_order' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phase' => GrowthPlanPhase::class,
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(GrowthPlan::class, 'growth_plan_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class);
    }
}
