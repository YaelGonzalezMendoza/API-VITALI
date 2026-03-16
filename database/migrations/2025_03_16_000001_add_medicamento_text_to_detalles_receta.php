<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detalles_receta', function (Blueprint $table) {
            if (! Schema::hasColumn('detalles_receta', 'medicamento_nombre')) {
                $table->string('medicamento_nombre', 255)->nullable()->after('id_medicamento');
            }
        });

        // Hacer id_medicamento nullable para permitir detalle solo con nombre en texto (sin catálogo)
        if (Schema::hasColumn('detalles_receta', 'id_medicamento')) {
            $driver = Schema::getConnection()->getDriverName();
            if ($driver === 'mysql') {
                $exists = DB::selectOne("SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'detalles_receta' AND CONSTRAINT_TYPE = 'FOREIGN KEY' AND CONSTRAINT_NAME = 'detalles_receta_ibfk_2'");
                if ($exists) {
                    DB::statement('ALTER TABLE detalles_receta DROP FOREIGN KEY detalles_receta_ibfk_2');
                }
            } else {
                Schema::table('detalles_receta', function (Blueprint $table) {
                    $table->dropForeign(['id_medicamento']);
                });
            }
            Schema::table('detalles_receta', function (Blueprint $table) {
                $table->unsignedBigInteger('id_medicamento')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        Schema::table('detalles_receta', function (Blueprint $table) {
            $table->unsignedBigInteger('id_medicamento')->nullable(false)->change();
        });
        DB::statement('ALTER TABLE detalles_receta ADD CONSTRAINT detalles_receta_ibfk_2 FOREIGN KEY (id_medicamento) REFERENCES medicamentos (id)');
        Schema::table('detalles_receta', function (Blueprint $table) {
            if (Schema::hasColumn('detalles_receta', 'medicamento_nombre')) {
                $table->dropColumn('medicamento_nombre');
            }
        });
    }
};
