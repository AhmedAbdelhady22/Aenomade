<?php

namespace App\Models;

use Database\Factories\AuditOptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'audit_question_id',
    'label',
    'value',
    'score',
    'confidence_modifier',
    'skip_category',
    'sort_order',
])]
class AuditOption extends Model
{
    /** @use HasFactory<AuditOptionFactory> */
    use HasFactory;

    /**
     * `skip_category` is stored for a possible future overlay. Question
     * visibility today uses AuditQuestion dependency rules, not this flag.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'confidence_modifier' => 0,
        'skip_category' => false,
        'sort_order' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'confidence_modifier' => 'decimal:2',
            'skip_category' => 'boolean',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(AuditQuestion::class, 'audit_question_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(AuditResponse::class);
    }
}
