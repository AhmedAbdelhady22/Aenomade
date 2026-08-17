<?php

use App\Enums\GrowthPlanStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('audit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('status')->default(GrowthPlanStatus::Draft->value)->index();
            $table->string('budget_range')->nullable();
            $table->string('timeline')->nullable();
            $table->string('digital_presence')->nullable();
            $table->boolean('custom_strategy_required')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_plans');
    }
};
