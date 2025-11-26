<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    //
    use HasFactory;

    // Especificar el nombre de la tabla
    protected $table = 'proveedores';
    
    // Campos que se pueden llenar masivamente 
    protected $fillable = [
        'nombre',
        'servicio_prestado',
        'direccion',
        'cod_pais',
        'telefono',
        'correo',
        'representante'
    ];

    // Relación con las entradas
    public function entradas()
    {
        return $this->hasMany(Entrada::class);
    }
}
