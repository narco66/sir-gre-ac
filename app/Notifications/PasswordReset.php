<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordReset extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $temporaryPassword
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe - SIR-GRE-AC')
            ->greeting("Bonjour {$notifiable->name},")
            ->line('Votre mot de passe a été réinitialisé par un administrateur.')
            ->line('Voici votre nouveau mot de passe temporaire:')
            ->line("**{$this->temporaryPassword}**")
            ->line('Veuillez vous connecter et changer votre mot de passe dès que possible.')
            ->action('Se connecter', route('login'))
            ->line('Si vous n\'avez pas demandé cette réinitialisation, veuillez contacter un administrateur.');
    }
}
