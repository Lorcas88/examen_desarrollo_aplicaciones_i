<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Roles seeding
        $roles = [
            ['nombre' => 'admin', 'descripcion' => 'Administrador del sistema'],
            ['nombre' => 'user', 'descripcion' => 'Usuario estándar'],
        ];
        foreach ($roles as $role) {
            Rol::firstOrCreate(['nombre' => $role['nombre']], $role);
        }

        // Usuarios fijos
        $adminRole = Rol::where('nombre', 'admin')->first();
        $userRole = Rol::where('nombre', 'user')->first();

        \App\Models\User::firstOrCreate(
            ['email' => 'admin@ventasfix.cl'],
            [
                'nombre' => 'Admin',
                'apellido' => 'Test',
                'rut' => '123-6',
                'password' => bcrypt('admin123'),
                'roles_id' => $adminRole->id,
            ]
        );

        \App\Models\User::firstOrCreate(
            ['email' => 'user@ventasfix.cl'],
            [
                'nombre' => 'Usuario',
                'apellido' => 'Normal',
                'rut' => '124-4',
                'password' => bcrypt('user123'),
                'roles_id' => $userRole->id,
            ]
        );

        \App\Models\User::factory(10)->create();
        \App\Models\Productos::factory(50)->create();
        \App\Models\Clientes::factory(10)->create();
        
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
