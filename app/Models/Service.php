<?php

namespace App\Models;

use App\Models\Concerns\OrderedActive;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'service_category_id',
    'name',
    'slug',
    'short_description',
    'description',
    'problem',
    'solution',
    'deliverables',
    'process',
    'featured',
    'is_active',
    'sort_order',
    'meta_title',
    'meta_description',
    'og_image',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory, OrderedActive;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'featured' => false,
        'is_active' => true,
        'sort_order' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deliverables' => 'array',
            'process' => 'array',
            'featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function caseStudies(): BelongsToMany
    {
        return $this->belongsToMany(CaseStudy::class)->withTimestamps();
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }

    public function growthPlanItems(): HasMany
    {
        return $this->hasMany(GrowthPlanItem::class);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        return $this->active()
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }
}
