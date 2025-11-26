<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Salida extends Model
{
    protected $table = 'salidas';

    protected $fillable = [
        'usuario_id',
        'departamento',
        'empresa',
        'entrega',
        'dotacion',
        'fecha_salida',
        // 'producto_id',
    ];

    protected static function boot()
{
    parent::boot();

    static::creating(function ($salida) {
        $fecha = Carbon::now()->format('Ymd'); // Fecha en formato YYYYMMDD
        
        // Obtener el nombre del departamento desde la relación
        $departamento = $salida->departamento->nombre ?? 'OTRO';

        // Definir códigos cortos de departamentos
        $departamentos = [
            'RRHH' => 'RRHH',
            'SISTEMAS' => 'SIST',
            'COMPRAS' => 'COMP',
            'AGENCIAS' => 'AGEN',
        ];

        // Obtener el código corto del departamento
        $depto = $departamentos[$departamento] ?? 'OTRO';

        // Buscar el último número usado para este departamento en el mismo día
        $ultimo = Salida::where('departamento_id', $salida->departamento_id)
            ->whereDate('created_at', Carbon::today())
            ->count(); // Contar registros en lugar de usar max('contador')

        $contador = $ultimo + 1;

        // Asignar el código generado
        $salida->codigo = "{$depto}-{$fecha}-" . str_pad($contador, 5, '0', STR_PAD_LEFT);
    });
}

    // // relación con el producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    // Relación con el usuario
    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }   

    public function entrada()
    {
        return $this->belongsTo(Entrada::class);
    }
    public function detalleSalidas(){
        return $this->hasMany(DetalleSalida::class);
    }
    public function departamento(){
        return $this->belongsTo(Departamento::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
