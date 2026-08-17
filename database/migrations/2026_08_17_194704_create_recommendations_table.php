<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('summary')->nullable();
            $table->text('body')->nullable();
            $table->decimal('min_score', 5, 2)->nullable();
            $table->decimal('max_score', 5, 2)->nullable();
            $table->unsignedTinyInteger('impact')->default(5);
            $table->unsignedTinyInteger('urgency')->default(5);
            $table->unsignedTinyInteger('effort')->default(5);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::table('scoring_rules', function (Blueprint $table) {
            $table->foreignId('recommendation_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('scoring_rules', function (Blueprint $table) {
            $table->dropConstrainedForeignId('recommendation_id');
        });

        Schema::dropIfExists('recommendations');
    }
};
