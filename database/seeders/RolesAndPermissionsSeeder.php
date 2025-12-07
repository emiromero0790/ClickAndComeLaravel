<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        Permission::create(['name' => 'ver_restaurantes']);
        Permission::create(['name' => 'crear_restaurantes']);
        Permission::create(['name' => 'editar_restaurantes']);
        Permission::create(['name' => 'eliminar_restaurantes']);

        Permission::create(['name' => 'gestionar_reservas']);

        Permission::create(['name' => 'ver_usuarios']);
        Permission::create(['name' => 'bloquear_usuario']);

        Permission::create(['name' => 'ver_estadisticas']);
        Permission::create(['name' => 'ver_pagos']);

        $clienteRole = Role::create(['name' => 'cliente']);
        $clienteRole->givePermissionTo(['ver_restaurantes']);

        $duenoRole = Role::create(['name' => 'dueno']);
        $duenoRole->givePermissionTo([
            'ver_restaurantes',
            'editar_restaurantes',
            'gestionar_reservas',
            'bloquear_usuario'
        ]);

        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());
        User::create([
            'nombre' => 'Admin User',
            'email' => 'admin@app.com',
            'password_hash' => Hash::make('password'),
            'telefono' => '111111',
            'fecha_creacion' => now()
        ])->assignRole($adminRole);

        $duenoUser = User::create([
            'nombre' => 'Dueño User',
            'email' => 'dueno@app.com',
            'password_hash' => Hash::make('password'),
            'telefono' => '222222',
            'fecha_creacion' => now()
        ]);
        $duenoUser->assignRole($duenoRole);

        User::create([
            'nombre' => 'Cliente User',
            'email' => 'cliente@app.com',
            'password_hash' => Hash::make('password'),
            'telefono' => '333333',
            'fecha_creacion' => now()
        ])->assignRole($clienteRole);
        \App\Models\Restaurante::where('id_restaurante', 1)->update(['id_usuario_dueno' => $duenoUser->id_usuario]);
        \App\Models\Restaurante::where('id_restaurante', 2)->update(['id_usuario_dueno' => $duenoUser->id_usuario]);
    }
}
