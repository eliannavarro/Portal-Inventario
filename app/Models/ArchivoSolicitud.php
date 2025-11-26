<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchivoSolicitud extends Model
{
    use HasFactory;

    protected $table = 'archivos_solicitudes';
    protected $fillable = [
        'subido_por', 
        'solicitud_id', 
        'nombre_archivo', 
        'ruta_descarga', 
        'ruta_archivo', 
        'tipo_archivo',
    ];

    // Relación con la solicitud
    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }
}

