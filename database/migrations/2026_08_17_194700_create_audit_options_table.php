<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_question_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('value');
            $table->decimal('score', 8, 2)->nullable();
            $table->decimal('confidence_modifier', 8, 2)->default(0);
            $table->boolean('skip_category')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('audit_questions', function (Blueprint $table) {
            $table->foreignId('depends_on_option_id')
                ->nullable()
                ->after('depends_on_question_id')
                ->constrained('audit_options')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('audit_questions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('depends_on_option_id');
        });

        Schema::dropIfExists('audit_options');
    }
};
