<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detalles_receta', function (Blueprint $table) {
            if (! Schema::hasColumn('detalles_receta', 'dosis')) {
                $table->string('dosis', 255)->nullable()->after('medicamento_nombre');
            }
            if (! Schema::hasColumn('detalles_receta', 'frecuencia')) {
                $table->string('frecuencia', 255)->nullable()->after('dosis');
            }
            if (! Schema::hasColumn('detalles_receta', 'duracion')) {
                $table->string('duracion', 255)->nullable()->after('frecuencia');
            }
            if (! Schema::hasColumn('detalles_receta', 'indicaciones')) {
                $table->text('indicaciones')->nullable()->after('duracion');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detalles_receta', function (Blueprint $table) {
            if (Schema::hasColumn('detalles_receta', 'dosis')) {
                $table->dropColumn('dosis');
            }
            if (Schema::hasColumn('detalles_receta', 'frecuencia')) {
                $table->dropColumn('frecuencia');
            }
            if (Schema::hasColumn('detalles_receta', 'duracion')) {
                $table->dropColumn('duracion');
            }
            if (Schema::hasColumn('detalles_receta', 'indicaciones')) {
                $table->dropColumn('indicaciones');
            }
        });
    }
};
