<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    //
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'empresa',
        'nombre',
        'descripcion',
        'marca',    
        'categoria',
        'departamento_id',
        'stock_min',
        'stock',
    ];

    // GETTER PARA LAS CATEGORIAS
    public static function getCategorias()
    {
        return [
            'EQUIPOS_TECNOLOGICOS',
            'SUMINISTROS_DE_OFICINA',
            'DOTACION_Y_UNIFORMES',
            'ELEMENTOS_DE_PROTECCION_PERSONAL',
            'HERRAMIENTAS_Y_EQUIPOS_DE_TRABAJO',
            'MATERIAL_LOGISTICO',
            'EQUIPOS_EN_MANTENIMIENTO_O_BAJA'
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($producto) {
            // Convertir la categoría a siglas (primera letra de cada palabra)
            $siglasCategoria = self::obtenerSiglas($producto->categoria);
    
            // Buscar el último número usado para esta categoría
            $ultimoProducto = self::where('codigo', 'like', $siglasCategoria . '-%')
                ->orderBy('codigo', 'desc')
                ->first();
    
            // Calcular el siguiente número secuencial
            $numeroSecuencial = $ultimoProducto
                ? (int) substr($ultimoProducto->codigo, strlen($siglasCategoria) + 1) + 1
                : 1;
    
            // Formatear el número secuencial con ceros iniciales (ejemplo: 0001)
            $numeroFormateado = str_pad($numeroSecuencial, 4, '0', STR_PAD_LEFT);
    
            // Asignar el código al producto
            $producto->codigo = $siglasCategoria . '-' . $numeroFormateado;
        });
    }
    protected static function obtenerSiglas($categoria)
    {
        // Reemplazar guiones bajos por espacios y convertir en palabras separadas
        $palabras = explode(' ', str_replace('_', ' ', $categoria));

        // Obtener la primera letra de cada palabra y convertir a mayúsculas
        $siglas = '';
        foreach ($palabras as $palabra) {
            $siglas .= strtoupper(substr($palabra, 0, 1));
        }

        return $siglas;
    }

    // Relación con las entradas
    public function entradas()
    {
        return $this->hasMany(Entrada::class);
    }
    public function salidas()
    {
        return $this->hasMany(Salida::class);
    }
    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }
    public function detalleEntrada()
    {
        return $this->hasMany(DetalleEntrada::class);
    }
    public function detalleSalida()
    {
        return $this->hasMany(DetalleSalida::class);
    }
}
