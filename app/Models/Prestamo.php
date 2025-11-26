<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';

    protected $fillable = [
        'solicitud_id',
        'user_id',
        'tipo',
        'name',
        'cedula',
        'valor_solicitado',
        'proposito',
        'empleado',
        'fecha'
    ];
}
