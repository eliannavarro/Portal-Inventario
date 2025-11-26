<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestamoCombarranquilla extends Model
{
    use HasFactory;

    protected $table = 'prestamo_combarranquilla';

    protected $fillable = [
        'solicitud_id',
        'fecha_solicitud',
        'fecha_nacimiento',
        'fecha_expedicion',
        'fecha_ingreso',
        'fecha_vencimiento_contrato',
        'nombres',
        'lugar_nacimiento',
        'tipo_identificacion',
        'numero_identificacion',
        'lugar_expedicion',
        'cabeza_hogar',
        'hijos',
        'personas_cargo',
        'tipo_vivienda',
        'direccion_residencia',
        'ciudad',
        'departamento',
        'estrato',
        'barrio',
        'correo',
        'telefono',
        'celular',
        'nivel_estudio',
        'maneja_recursos_publicos',
        'ejerce_cargos_publicos',
        'tiene_reconocimiento_publicos',
        'relacion_con_persona_expuesta_publicamente',
        'estado_civil',
        'tipo_identificacion_conyuge',
        'nombre_conyuge',
        'numero_identificacion_conyuge',
        'telefono_conyuge',
        'nit_empresa',
        'nombre_empresa',
        'direccion_empresa',
        'cargo_que_desempeña',
        'telefono_empresa',
        'salario_basico_mensual',
        'deduccion_de_salarios',
        'otros_ingresos',
        'prestamos_libranza',
        'otros_ingresos_1_tipo',
        'otros_ingresos_1_value',
        'prestamos_ordinarios',
        'otros_ingresos_2_tipo',
        'otros_ingresos_2_value',
        'embargo',
        'otros_ingresos_3_tipo',
        'otros_ingresos_3_value',
        'gastos_familiares',
        'total_salarios',
        'total_descuentos',
        'tipo_contrato',
        'egresos_mensuales',
        'activos',
        'pasivos',
        'afinidad_consanguinidad_familiares_peps',
        'nombre_cargo_peps',
        'detalles_pagos',
        'cuantia_credito',
        'plazo_amortizacion',
        'cedula_referencia',
        'nombre_referencia',
        'telefono_referencia',
        'direccion_referencia',
        'municipio_referencia',
    ];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }
}
