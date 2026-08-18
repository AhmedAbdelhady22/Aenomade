<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_questions', function (Blueprint $table) {
            $table->string('key')->nullable()->unique()->after('audit_category_id');
        });
    }

    public function down(): void
    {
        Schema::table('audit_questions', function (Blueprint $table) {
            $table->dropUnique(['key']);
            $table->dropColumn('key');
        });
    }
};
