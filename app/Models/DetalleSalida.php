<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleSalida extends Model
{
    protected $table = 'detalle_salida';

    protected $fillable = [
        'salida_id',
        'producto_id',
        'cantidad',
        'observacion'
    ];

    public function salida(){
        return $this->belongsTo(Salida::class);
    }

    // Relación con el producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function devoluciones()
{
    return $this->hasMany(Devolucion::class, 'detalle_salida_id');
}

}
