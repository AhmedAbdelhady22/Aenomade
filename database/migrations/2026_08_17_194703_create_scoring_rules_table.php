<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scoring_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('audit_question_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('audit_option_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->json('conditions')->nullable();
            $table->decimal('score_impact', 8, 2)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scoring_rules');
    }
};
