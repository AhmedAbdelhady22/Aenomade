<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('audit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('audit_question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('audit_option_id')->nullable()->constrained()->nullOnDelete();
            $table->text('value_text')->nullable();
            $table->json('value_json')->nullable();
            $table->timestamps();

            $table->unique(['audit_id', 'audit_question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_responses');
    }
};
