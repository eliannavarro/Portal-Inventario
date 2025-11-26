<?php

namespace Database\Seeders;

use App\Models\Empleado;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Empleado::create([
            'nombre' => 'Empleado 1',
            'cedula' => '1234',
            'area' => 'operativo',
        ]);

        Empleado::create([
            'nombre' => 'Empleado 2',
            'cedula' => '12345',
            'area' => 'administrativo',
        ]);

        Empleado::create([
            'nombre' => 'Empleado 3',
            'cedula' => '321',
            'area' => 'operativo',
        ]);

        Empleado::create([
            'nombre' => 'Empleado 4',
            'cedula' => '54321',
            'area' => 'administrativo',
        ]);

        Empleado::create([
            'nombre' => 'Empleado 5',
            'cedula' => '123456',
            'area' => 'operativo',
        ]);
    }
}
