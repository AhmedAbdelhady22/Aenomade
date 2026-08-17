<?php

namespace Database\Factories;

use App\Models\Audit;
use App\Models\AuditOption;
use App\Models\AuditQuestion;
use App\Models\AuditResponse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditResponse>
 */
class AuditResponseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'audit_id' => Audit::factory(),
            'audit_question_id' => AuditQuestion::factory(),
            'audit_option_id' => AuditOption::factory(),
        ];
    }
}
