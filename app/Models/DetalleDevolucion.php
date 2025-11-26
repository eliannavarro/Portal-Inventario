<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleDevolucion extends Model
{
    protected $table = 'detalle_devolucion';

    protected $fillable = [
        'devolucion_id',
        'producto_id',
        'cantidad',
        'observacion'
    ];

    public function devolucion(){
        return $this->belongsTo(Devolucion::class);
    }

    // Relación con el producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
