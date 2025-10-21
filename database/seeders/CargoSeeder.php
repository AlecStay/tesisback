<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cargos = [
            ['nombre_cargo' => 'Estudiante'],
            ['nombre_cargo' => 'Profesor'],
            ['nombre_cargo' => 'Decano'],
            ['nombre_cargo' => 'Vicedecano'],
            ['nombre_cargo' => 'Director de Programa'],
            ['nombre_cargo' => 'Coordinador Académico'],
            ['nombre_cargo' => 'Jefe de Departamento'],
            ['nombre_cargo' => 'Secretario Académico'],
            ['nombre_cargo' => 'Funcionario Administrativo'],
            ['nombre_cargo' => 'Personal de Servicios'],
            ['nombre_cargo' => 'Investigador'],
            ['nombre_cargo' => 'Auxiliar de Cátedra'],
            ['nombre_cargo' => 'Monitor'],
            ['nombre_cargo' => 'Bibliotecario'],
            ['nombre_cargo' => 'Técnico de Laboratorio'],
        ];

        foreach ($cargos as $cargo) {
            DB::table('cargos')->insertOrIgnore([
                'nombre_cargo' => $cargo['nombre_cargo'],
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now(),
            ]);
        }
    }
}
