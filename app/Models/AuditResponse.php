<?php

namespace App\Models;

use Database\Factories\AuditResponseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'audit_id',
    'audit_question_id',
    'audit_option_id',
    'value_text',
    'value_json',
])]
class AuditResponse extends Model
{
    /** @use HasFactory<AuditResponseFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value_json' => 'array',
        ];
    }

    public function audit(): BelongsTo
    {
        return $this->belongsTo(Audit::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(AuditQuestion::class, 'audit_question_id');
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(AuditOption::class, 'audit_option_id');
    }
}
