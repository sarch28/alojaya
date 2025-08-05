<?php

namespace App\Notifications;

use App\Models\Reserva;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ReservaCreada extends Notification
{
    use Queueable;

    protected $reserva;

    public function __construct(Reserva $reserva)
    {
        $this->reserva = $reserva;
    }

    public function via($notifiable)
    {
        return ['mail']; // También puedes agregar 'database' si luego quieres usar notificaciones en la base de datos
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Reserva realizada')
                    ->line('Has realizado una reserva para la propiedad: ' . $this->reserva->propiedad->titulo)
                    ->line('Fechas: del ' . $this->reserva->fecha_inicio . ' al ' . $this->reserva->fecha_fin)
                    ->line('Total: $' . number_format($this->reserva->total, 2))
                    ->action('Ver mis reservas', url('/reservas/mis'))
                    ->line('Gracias por usar  ¡AlojaYa!.');
    }
}
