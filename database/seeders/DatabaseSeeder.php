<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ejecutar seeders en orden correcto (respetando dependencias)
        $this->call([
            SexoSeeder::class,
            AsistenciaTipoSeeder::class,
            UsuarioSeeder::class,
            UserSeeder::class,
            EmpleadoSeeder::class,
        ]);

        $this->command->info('¡Seeders ejecutados exitosamente!');
        $this->command->info('Usuarios creados:');
        $this->command->info('- admin / admin123');
        $this->command->info('- supervisor / supervisor123');
        $this->command->info('- operador / operador123');
        $this->command->info('');
        $this->command->info('Usuarios Laravel (tabla users):');
        $this->command->info('- admin@asistencia.com / admin123');
        $this->command->info('- supervisor@asistencia.com / supervisor123');
        $this->command->info('- operador@asistencia.com / operador123');
    }
}