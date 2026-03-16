<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('citas') && ! Schema::hasColumn('citas', 'created_at')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->dateTime('created_at')->nullable();
            });
        }

        if (Schema::hasTable('recetas') && ! Schema::hasColumn('recetas', 'created_at')) {
            Schema::table('recetas', function (Blueprint $table) {
                $table->dateTime('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('citas') && Schema::hasColumn('citas', 'created_at')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
        if (Schema::hasTable('recetas') && Schema::hasColumn('recetas', 'created_at')) {
            Schema::table('recetas', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
    }
};
