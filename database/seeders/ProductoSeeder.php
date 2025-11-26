<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Producto::create([
            'empresa' => 'RIB',
            'nombre' => 'Producto 1',
            'descripcion' => 'Descripción 1',
            'marca' => 'Marca 1',
            'categoria' => 'EQUIPOS_TECNOLOGICOS',
            'departamento_id' => '1',
            'stock_min' => '100',
            'stock' => '50',
        ]);

        Producto::create([
            'empresa' => 'TIC',
            'nombre' => 'Producto 2',
            'descripcion' => 'Descripción 2',
            'marca' => 'Marca 2',
            'categoria' => 'EQUIPOS_TECNOLOGICOS',
            'departamento_id' => '2',
            'stock_min' => '100',
        ]);

        Producto::create([
            'empresa' => 'TIC',
            'nombre' => 'Producto 3',
            'descripcion' => 'Descripción 3',
            'marca' => 'Marca 3',
            'categoria' => 'EQUIPOS_TECNOLOGICOS',
            'departamento_id' => '3',
            'stock_min' => '100',
        ]);

        Producto::create([
            'empresa' => 'RIB',
            'nombre' => 'Producto 4',
            'descripcion' => 'Descripción 4',
            'marca' => 'Marca 4',
            'categoria' => 'EQUIPOS_TECNOLOGICOS',
            'departamento_id' => '4',
            'stock_min' => '100',
            'stock' => '20'
        ]);

        Producto::create([
            'nombre' => 'Producto 5',
            'descripcion' => 'Descripción 5',
            'marca' => 'Marca 5',
            'categoria' => 'EQUIPOS_TECNOLOGICOS',
            'departamento_id' => '1',
            'stock_min' => '100',
        ]);
    }
}
