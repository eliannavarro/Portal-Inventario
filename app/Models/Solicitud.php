<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';

    protected $fillable = [
        'user_id',
        'tipo',
        'categoria',
        'estado',
        'respondida_por',
    ];

    // Generar código único antes de crear la solicitud
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($solicitud) {
            // Definir las 3 letras mayúsculas
            $letrasCategoria = [
                'eps' => 'EPS',
                'caja_compensacion' => 'ACC',
                'prestamos' => 'PRT',
                'auxilio_de_lentes' => 'AUX',
                'vacaciones_y_permisos' => 'VYP',
                'certificaciones_laborales' => 'CL',
                'actualizacion_datos_personales' => 'ADP',
                'descargos_o_quejas_laborales' => 'DQL',
                'solicitudes_contratacion_o_despido' => 'SCD',
                'mantenimiento_instalaciones' => 'MI',
                'solicitud_insumos_papeleria' => 'SIP',
                'transporte_corporativo' => 'TC',
                'seguridad_higiene' => 'SH',
                'infraestructura_mobiliario' => 'IM',
                'soporte_equipos_software' => 'SES',
                'accesos_plataformas_sistemas' => 'APS',
                'configuracion_correos_electronicos' => 'CCE',
                'reporte_fallas_tecnicas' => 'RFT',
                'solicitud_licencias_software' => 'SLS',
                'reembolsos_viaticos' => 'RV',
                'pagos_facturacion' => 'PF',
                'solicitud_anticipos' => 'SA',
                'consultas_nomina_descuentos' => 'CND',
                'reportes_gastos' => 'RG',
                'anticipo_arriendo_moto' => 'AAM',
                'solicitud_prestamo' => 'SP',
                'anticipo_sueldo' => 'AS',
                'anticipo_prima' => 'AP',
            ];

            // Obtener las letras correspondientes al tipo de la solicitud
            $letras = $letrasCategoria[$solicitud->tipo] ?? 'GEN'; // GEN coo valor predeterminado 

            // Buscar solo los códigos que comiencen con las letras del tipo actual
            $ultimoCodigo = Solicitud::where('codigo', 'like', $letras . '-%')
                ->orderBy('codigo', 'desc')
                ->value('codigo');

            // Si existe un código para ese tipo
            if ($ultimoCodigo) {
                // Extrar el número del último codigo registrado
                $numero = intval(substr($ultimoCodigo, -4));
                $nuevoNumero = str_pad($numero + 1, 4, '0', STR_PAD_LEFT);
            } else {
                // Si no hay ningún código registrado para este tipo, iniciar desde 0001
                $nuevoNumero = '0001';
            }

            // Generar el nuevo código
            $solicitud->codigo = $letras . '-' . $nuevoNumero;
        });
    }

    // Relación con el usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con el administraodr que respondió la solicitud
    public function respondeBy()
    {
        return $this->belongsTo(User::class, 'respondida_por');
    }

    // Relación con los archivos
    public function archivos()
    {
        return $this->hasMany(ArchivoSolicitud::class);
    }

}
