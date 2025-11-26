<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleEntrada extends Model
{
    protected $table = 'detalle_entrada';

    protected $fillable = [
        'entrada_id',
        'producto_id',
        'cantidad',
        'observacion'
    ];

    public function entrada(){
        return $this->belongsTo(Entrada::class);
    }
    public function producto() {
        return $this->belongsTo(Producto::class);
    }
}
