<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_category_id')->constrained()->cascadeOnDelete();
            $table->string('question');
            $table->text('help_text')->nullable();
            $table->string('type');
            $table->boolean('is_required')->default(true);
            $table->foreignId('depends_on_question_id')->nullable()->constrained('audit_questions')->nullOnDelete();
            $table->string('depends_on_operator')->nullable();
            $table->json('depends_on_value')->nullable();
            $table->decimal('weight', 8, 2)->default(1);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_questions');
    }
};
