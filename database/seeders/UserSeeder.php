<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@asistencia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'name' => 'Supervisor',
            'email' => 'supervisor@asistencia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('supervisor123'),
        ]);

        User::create([
            'name' => 'Usuario Operador',
            'email' => 'operador@asistencia.com',
            'email_verified_at' => now(),
            'password' => Hash::make('operador123'),
        ]);
    }
}