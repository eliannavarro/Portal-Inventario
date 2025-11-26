<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudHistory extends Model
{
    protected $table = 'history';
    protected $fillable = [
        'user_id', 
        'solicitud_id',
        'archivos_id',
        'comentarios',
        'estado',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'solicitud_id');
    }
}
