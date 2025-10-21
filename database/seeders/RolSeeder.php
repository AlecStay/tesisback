<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'SuperAdmin',
            'Administrador', 
            'Usuario'
        ];

        foreach ($roles as $rol) {
            DB::table('rols')->insertOrIgnore([
                'nombre_rol' => $rol,
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now(),
            ]);
        }
    }
}
