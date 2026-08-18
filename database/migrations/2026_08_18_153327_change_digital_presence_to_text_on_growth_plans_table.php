<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('growth_plans', function (Blueprint $table) {
            $table->text('digital_presence')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('growth_plans', function (Blueprint $table) {
            $table->string('digital_presence')->nullable()->change();
        });
    }
};
