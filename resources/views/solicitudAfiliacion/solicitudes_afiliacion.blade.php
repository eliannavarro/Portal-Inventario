@extends('layouts.app')

@section('title', 'Solicitud de Préstamo')

@section('styles')
    @vite('resources/css/solicitudes/solicitudes_afiliacion.css')
@endsection

@section('content')

    <div class="info">SELECCIONE UNA SOLICITUD</div>
    <div class="container">
        <a href="{{ route('solicitudes.show.eps')}}" class="custom-link">
            <div class="card">
                <div class="card-image">
                    {{-- <img class="logo-comba" src="{{ asset('img/logo_comba_B.png') }}" alt="LOGO RIB LOGISTICAS" style="height: 50%;"> --}}
                </div>
                <div class="card-content">
                    <div class="card-header">
                        <i>1</i>
                        <h4>AFILIACIÓN A EPS</h4>
                    </div>
                    <div class="card-boddy">
                        <p>Formulario digital para el registro de beneficiarios a EPS, con opciones para hijos, cónyuge y padres. Incluye validación de requisitos específicos y carga de documentos según el tipo de beneficiario seleccionado.</p>
                    </div>
                </div>
            </div>
        </a>

        <a href="{{route('solicitudes.show.caja')}}" class="custom-link">
            <div class="card">
                <div class="card-image">
                    {{-- <img class="" src="{{ asset('img/LOGO_RIB_R.png') }}" alt="LOGO RIB LOGISTICAS"> --}}
                </div>
                <div class="card-content">
                    <div class="card-header">
                        <i>2</i>
                        <h4>AFILIACIÓN A CAJA DE COMPENSACIÓN</h4>
                    </div>
                    <div class="card-boddy">
                        <p>Formulario digital para gestionar la afiliación de beneficiarios a la caja de compensación, con requisitos específicos para diferentes categorías: hijos menores y mayores, cónyuge y padres. Incluye carga de documentos según el tipo de beneficiario seleccionado.</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
@endsection
