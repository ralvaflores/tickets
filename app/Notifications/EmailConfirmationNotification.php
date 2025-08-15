<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class EmailConfirmationNotification extends VerifyEmail
{
    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Confirma tu dirección de correo electrónico')
            ->greeting('¡Hola ' . $notifiable->first_name . '!')
            ->line('Gracias por registrarte en nuestra plataforma.')
            ->line('Para completar tu registro, necesitas confirmar tu dirección de correo electrónico.')
            ->action('Confirmar Email', $verificationUrl)
            ->line('Si no creaste una cuenta, no es necesario realizar ninguna acción.')
            ->line('Este enlace de verificación expirará en 60 minutos.')
            ->salutation('Saludos,')
            ->salutation('El equipo de ' . config('app.name'));
    }
}
