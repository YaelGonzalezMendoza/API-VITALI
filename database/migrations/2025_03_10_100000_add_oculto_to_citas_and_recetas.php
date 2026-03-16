<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('citas')) {
            Schema::table('citas', function (Blueprint $table) {
                if (! Schema::hasColumn('citas', 'oculto_paciente')) {
                    $table->boolean('oculto_paciente')->default(false);
                }
                if (! Schema::hasColumn('citas', 'oculto_medico')) {
                    $table->boolean('oculto_medico')->default(false);
                }
            });
        }

        if (Schema::hasTable('recetas')) {
            Schema::table('recetas', function (Blueprint $table) {
                if (! Schema::hasColumn('recetas', 'oculto_paciente')) {
                    $table->boolean('oculto_paciente')->default(false);
                }
                if (! Schema::hasColumn('recetas', 'oculto_medico')) {
                    $table->boolean('oculto_medico')->default(false);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('citas')) {
            Schema::table('citas', function (Blueprint $table) {
                if (Schema::hasColumn('citas', 'oculto_paciente')) {
                    $table->dropColumn('oculto_paciente');
                }
                if (Schema::hasColumn('citas', 'oculto_medico')) {
                    $table->dropColumn('oculto_medico');
                }
            });
        }
        if (Schema::hasTable('recetas')) {
            Schema::table('recetas', function (Blueprint $table) {
                if (Schema::hasColumn('recetas', 'oculto_paciente')) {
                    $table->dropColumn('oculto_paciente');
                }
                if (Schema::hasColumn('recetas', 'oculto_medico')) {
                    $table->dropColumn('oculto_medico');
                }
            });
        }
    }
};
