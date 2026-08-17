<?php

use App\Enums\AuditStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('industry_id')->nullable()->constrained()->nullOnDelete();
            $table->string('business_stage')->nullable();
            $table->string('goal')->nullable();
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->decimal('confidence_score', 5, 2)->nullable();
            $table->string('score_label')->nullable();
            $table->json('category_scores')->nullable();
            $table->string('status')->default(AuditStatus::Started->value)->index();
            $table->string('ip_hash', 64)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('completed_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
