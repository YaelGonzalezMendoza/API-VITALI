<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('citas') && Schema::hasColumn('citas', 'created_at')) {
            DB::table('citas')
                ->whereNull('created_at')
                ->update(['created_at' => DB::raw('fecha_hora')]);
        }

        if (Schema::hasTable('recetas') && Schema::hasColumn('recetas', 'created_at')) {
            $now = now()->format('Y-m-d H:i:s');
            // Recetas con fecha_emision: usar esa fecha a las 12:00; el resto: now()
            $driver = DB::getDriverName();
            if ($driver === 'mysql') {
                DB::statement("UPDATE recetas SET created_at = COALESCE(CONCAT(fecha_emision, ' 12:00:00'), ?) WHERE created_at IS NULL", [$now]);
            } else {
                DB::table('recetas')->whereNull('created_at')->update(['created_at' => $now]);
            }
        }
    }

    public function down(): void
    {
        // Optional: set created_at back to null for backfilled rows (we don't track which were backfilled)
    }
};
