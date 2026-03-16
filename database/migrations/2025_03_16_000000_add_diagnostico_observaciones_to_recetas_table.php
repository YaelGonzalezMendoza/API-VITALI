<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recetas', function (Blueprint $table) {
            if (! Schema::hasColumn('recetas', 'diagnostico')) {
                $table->text('diagnostico')->nullable()->after('id_medico');
            }
            if (! Schema::hasColumn('recetas', 'observaciones')) {
                $table->text('observaciones')->nullable()->after('diagnostico');
            }
        });
    }

    public function down(): void
    {
        Schema::table('recetas', function (Blueprint $table) {
            if (Schema::hasColumn('recetas', 'diagnostico')) {
                $table->dropColumn('diagnostico');
            }
            if (Schema::hasColumn('recetas', 'observaciones')) {
                $table->dropColumn('observaciones');
            }
        });
    }
};
