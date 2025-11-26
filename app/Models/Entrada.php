<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrada extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'producto_id',
        'usuario_id',
        'proveedor_id',
        'cantidad',
        'fecha_entrada'
    ];

    // relación con el producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    // Relación con el usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con el proveedor
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
    public function salidas()
    {
        return $this->hasMany(Salida::class);
    }
    public function detalleEntradas(){
        return $this->hasMany(DetalleEntrada::class);
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

}
