<?php

namespace App\Models;

use App\Enums\QuestionType;
use App\Models\Concerns\OrderedActive;
use Database\Factories\AuditQuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'audit_category_id',
    'key',
    'question',
    'help_text',
    'type',
    'is_required',
    'depends_on_question_id',
    'depends_on_option_id',
    'depends_on_operator',
    'depends_on_value',
    'weight',
    'is_active',
    'sort_order',
])]
class AuditQuestion extends Model
{
    /** @use HasFactory<AuditQuestionFactory> */
    use HasFactory, OrderedActive;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_required' => true,
        'weight' => 1,
        'is_active' => true,
        'sort_order' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => QuestionType::class,
            'is_required' => 'boolean',
            'depends_on_value' => 'array',
            'weight' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AuditCategory::class, 'audit_category_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(AuditOption::class)->orderBy('sort_order')->orderBy('id');
    }

    public function dependsOnQuestion(): BelongsTo
    {
        return $this->belongsTo(self::class, 'depends_on_question_id');
    }

    public function dependsOnOption(): BelongsTo
    {
        return $this->belongsTo(AuditOption::class, 'depends_on_option_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(AuditResponse::class);
    }

    public function scoringRules(): HasMany
    {
        return $this->hasMany(ScoringRule::class);
    }
}
