<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DetalleSalida;
use App\Models\User;

class Devolucion extends Model
{
    use HasFactory;

    protected $table = 'devoluciones';

    protected $fillable = ['detalle_salida_id', 'usuario_id', 'cantidad', 'motivo', 'estado'];

    // Relación con la tabla detalle_salida
    public function detalleSalida()
    {
        return $this->belongsTo(DetalleSalida::class, 'detalle_salida_id');
    }

    // Relación con la tabla users
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function empleado()
    {
        return $this->hasOneThrough(Empleado::class, Salida::class, 'id', 'id', 'salida_id', 'empleado_id');
    }
}
