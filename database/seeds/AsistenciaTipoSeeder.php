<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AsistenciaTipoSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        DB::table('asistencia_tipo')->insertOrIgnore([
            ['nombre' => 'entrada', 'activo' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'salida',  'activo' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
