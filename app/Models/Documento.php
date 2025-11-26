<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Documento extends Model
{
    use HasFactory;

    protected $table = 'documentos';
    protected $fillable = [
        'user_id', 
        'tipo', 
        'nombre_archivo', 
        'ruta_archivo', 
        'tipo_archivo',
        'descripcion', 
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
