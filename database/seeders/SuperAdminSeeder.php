<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si ya existe un super admin
        $existingAdmin = Usuario::where('rol', 'administrador')->first();
        
        if (!$existingAdmin) {
            Usuario::create([
                'nombres_completos' => 'Super Administrador',
                'email' => 'admin@universidad.edu.co',
                'tipo_identificacion' => 'cedula',
                'identificacion' => 'ADMIN001',
                'telefono' => '+57 1 234 5678',
                'contraseña' => 'admin123456', // Se hashea automáticamente
                'rol' => 'administrador',
                'activo' => true,
            ]);

            $this->command->info('Super administrador creado exitosamente');
            $this->command->info('Email: admin@universidad.edu.co');
            $this->command->info('Contraseña: admin123456');
        } else {
            $this->command->info('Ya existe un administrador en el sistema');
        }
    }
}
