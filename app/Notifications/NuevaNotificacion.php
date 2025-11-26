<?php
namespace App\Notifications; 

use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NuevaNotificacion extends Notification
{
    // Se agrega la propiedad solicitud_codigo en el constructor
    public function __construct(
        public $title,
        public $message = null,
        public $url = null,
        public $solicitud_codigo = null
    ) {}

    public function via($notifiable)    
    {
        $notifiable->notifications()->create([
            'id'           => (string) Str::uuid(),
            'type'         => static::class,
            'data'         => [
                'title'   => $this->title,
                'message' => $this->message,
                'url'     => $this->url,
            ],
            'solicitud_codigo' => $this->solicitud_codigo,
        ]);
    }

    // Este método queda para mantener la coherencia, aunque en este caso no es usado
    public function toDatabase($notifiable)
    {
        return [
            'title'   => $this->title,
            'message' => $this->message,
            'url'     => $this->url,
        ];
    }
}