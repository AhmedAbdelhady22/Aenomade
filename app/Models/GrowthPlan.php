<?php

namespace App\Models;

use App\Enums\BudgetRange;
use App\Enums\GrowthPlanStatus;
use Database\Factories\GrowthPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'audit_id',
    'lead_id',
    'title',
    'summary',
    'status',
    'budget_range',
    'timeline',
    'digital_presence',
    'custom_strategy_required',
])]
class GrowthPlan extends Model
{
    /** @use HasFactory<GrowthPlanFactory> */
    use HasFactory, HasUuids;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => GrowthPlanStatus::Draft->value,
        'custom_strategy_required' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => GrowthPlanStatus::class,
            'budget_range' => BudgetRange::class,
            'custom_strategy_required' => 'boolean',
        ];
    }

    public function audit(): BelongsTo
    {
        return $this->belongsTo(Audit::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(GrowthPlanItem::class)->orderBy('sort_order')->orderBy('id');
    }
}
