@vite(['resources/css/notifications.css'])

<div class="notification-card
@php
  $estado = str_replace("El estado de tu solicitud cambió a ", "", $message);
  $tipo = str_replace("Se te ha adjuntado un nuevo ", "", $title);
@endphp

@if ($estado === 'pendiente') notification-pending-before
@elseif($estado === 'aprobada') notification-approved-before
@elseif($estado === 'rechazada') notification-rejected-before
@elseif($estado === 'incompleto') notification-incomplete-before
@elseif($tipo === 'certificado' || $tipo === 'volante_pago') documento-before @endif

">
    <div class="icon-container">  </div>

    <div class="message-text-container" id="notification_text" >
      <p class="message-text"> {{$title}} </p>
    
      <p class="sub-text">{{$message}}</p>

      <p class="time">{{$time}}</p>
    </div>
    
  </div>

