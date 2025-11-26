<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;
    protected $table = 'departamentos';
    
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
    public function entradas()
    {
        return $this->hasMany(Entrada::class);
    }
    
}
