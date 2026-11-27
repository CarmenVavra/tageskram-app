<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Deutschsprachige Mail mit dem Link zum Zurücksetzen des Passworts (läuft über die Queue).
 */
class ResetPasswordNotification extends ResetPassword implements ShouldQueue
{
    use Queueable;

    public function toMail($notifiable): MailMessage
    {
        $minutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Tageskram: Passwort zurücksetzen')
            ->greeting('Hallo!')
            ->line('Du hast angefordert, das Passwort für dein Tageskram-Konto zurückzusetzen.')
            ->action('Neues Passwort festlegen', $this->resetUrl($notifiable))
            ->line("Der Link ist {$minutes} Minuten gültig.")
            ->line('Falls du das nicht warst, kannst du diese E-Mail einfach ignorieren – dein Passwort bleibt unverändert.')
            ->salutation('Viele Grüße, dein Tageskram');
    }
}
