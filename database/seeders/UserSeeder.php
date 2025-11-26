<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'RRHH',
            'email' => 'rrhh@gmail.com',
            'password' => bcrypt('12345678'),
            'cedula' => '1',
            'rol' => 'administrador',
            'telefono' => '123456789',
            'direccion' => 'Calle 123',
            'ciudad' => 'Barranquilla',
            'departamento_id' => '1',
        ]);

        User::factory()->create([
            'name' => 'SISTEMAS',
            'email' => 'sistemas@gmail.com',
            'password' => bcrypt('12345678'),
            'cedula' => '2',
            'rol' => 'administrador',
            'telefono' => '123456789',
            'direccion' => 'Calle 123',
            'ciudad' => 'Barranquilla',
            'departamento_id' => '2',
        ]);

        User::factory()->create([
            'name' => 'compras',
            'email' => 'compras@gmail.com',
            'password' => bcrypt('12345678'),
            'cedula' => '3',
            'rol' => 'administrador',
            'telefono' => '123456789',
            'direccion' => 'Calle 123',
            'ciudad' => 'Barranquilla',
            'departamento_id' => '3',
        ]);

        User::factory()->create([
            'name' => 'agencias',
            'email' => 'agencias@gmail.com',
            'password' => bcrypt('12345678'),
            'cedula' => '4',
            'rol' => 'administrador',
            'telefono' => '123456789',
            'direccion' => 'Calle 123',
            'ciudad' => 'Barranquilla',
            'departamento_id' => '4',
        ]);

        User::factory()->create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'password' => bcrypt('12345678'),
            'cedula' => '5',
            'rol' => 'usuario',
            'telefono' => '123456789',
            'direccion' => 'Calle 123',
            'ciudad' => 'Barranquilla',
            'departamento_id' => '2',
        ]);
    }
}
