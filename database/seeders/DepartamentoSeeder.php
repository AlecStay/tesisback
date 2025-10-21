<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departamentos = [
            ['nombre_departamento' => 'Departamento General', 'nomenclatura' => 'GRAL'],
            ['nombre_departamento' => 'Ingeniería de Sistemas', 'nomenclatura' => 'INGSIST'],
            ['nombre_departamento' => 'Ingeniería Civil', 'nomenclatura' => 'INGCIV'],
            ['nombre_departamento' => 'Administración de Empresas', 'nomenclatura' => 'ADMIN'],
            ['nombre_departamento' => 'Contaduría Pública', 'nomenclatura' => 'CONTA'],
            ['nombre_departamento' => 'Derecho', 'nomenclatura' => 'DERECHO'],
            ['nombre_departamento' => 'Medicina', 'nomenclatura' => 'MED'],
            ['nombre_departamento' => 'Psicología', 'nomenclatura' => 'PSICO'],
            ['nombre_departamento' => 'Educación', 'nomenclatura' => 'EDU'],
            ['nombre_departamento' => 'Ciencias Básicas', 'nomenclatura' => 'CBAS'],
            ['nombre_departamento' => 'Humanidades', 'nomenclatura' => 'HUM'],
            ['nombre_departamento' => 'Recursos Humanos', 'nomenclatura' => 'RRHH'],
            ['nombre_departamento' => 'Financiera', 'nomenclatura' => 'FIN'],
            ['nombre_departamento' => 'Tecnología de la Información', 'nomenclatura' => 'TI'],
            ['nombre_departamento' => 'Biblioteca', 'nomenclatura' => 'BIB'],
        ];

        foreach ($departamentos as $departamento) {
            DB::table('departamentos')->insertOrIgnore([
                'nombre_departamento' => $departamento['nombre_departamento'],
                'nomenclatura' => $departamento['nomenclatura'],
                'activo' => true,
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now(),
            ]);
        }
    }
}
