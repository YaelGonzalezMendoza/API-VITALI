<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('citas') && ! Schema::hasColumn('citas', 'oculto_historial_paciente')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->boolean('oculto_historial_paciente')->default(false);
            });
        }
        if (Schema::hasTable('recetas') && ! Schema::hasColumn('recetas', 'oculto_historial_paciente')) {
            Schema::table('recetas', function (Blueprint $table) {
                $table->boolean('oculto_historial_paciente')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('citas') && Schema::hasColumn('citas', 'oculto_historial_paciente')) {
            Schema::table('citas', fn (Blueprint $t) => $t->dropColumn('oculto_historial_paciente'));
        }
        if (Schema::hasTable('recetas') && Schema::hasColumn('recetas', 'oculto_historial_paciente')) {
            Schema::table('recetas', fn (Blueprint $t) => $t->dropColumn('oculto_historial_paciente'));
        }
    }
};
