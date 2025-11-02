<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('empleado')->insert([
            [
                'nombres' => 'Juan Carlos',
                'apepaterno' => 'García',
                'apmaterno' => 'López',
                'DNI' => '12345678',
                'CodigoDeBarras' => '1234567890123',
                'sexo_id' => 1, // Masculino
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombres' => 'María Elena',
                'apepaterno' => 'Rodríguez',
                'apmaterno' => 'Vásquez',
                'DNI' => '23456789',
                'CodigoDeBarras' => '2234567890123',
                'sexo_id' => 2, // Femenino
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombres' => 'Carlos Alberto',
                'apepaterno' => 'Mendoza',
                'apmaterno' => 'Silva',
                'DNI' => '34567890',
                'CodigoDeBarras' => '3234567890123',
                'sexo_id' => 1, // Masculino
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombres' => 'Ana Patricia',
                'apepaterno' => 'Flores',
                'apmaterno' => 'Morales',
                'DNI' => '45678901',
                'CodigoDeBarras' => '4234567890123',
                'sexo_id' => 2, // Femenino
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombres' => 'Roberto',
                'apepaterno' => 'Chávez',
                'apmaterno' => 'Herrera',
                'DNI' => '56789012',
                'CodigoDeBarras' => '5234567890123',
                'sexo_id' => 1, // Masculino
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}