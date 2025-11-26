<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Proveedor::create([
            'nombre' => 'Proveedor 1',
            'servicio_prestado' => 'Servicio 1',
            'direccion' => 'Dirección 1',
            'cod_pais' => 1,
            'telefono' => '123456789',
            'correo' => 'Proveedor1@gmail.com',
            'representante' => 'Representante 1',
        ]);

        Proveedor::create([
            'nombre' => 'Proveedor 2',
            'servicio_prestado' => 'Servicio 2',
            'direccion' => 'Dirección 2',
            'cod_pais' => 2,
            'telefono' => '123456789',
            'correo' => 'Proveedor2@gmail.com',
            'representante' => 'Representante 2',
        ]);
    }
}
