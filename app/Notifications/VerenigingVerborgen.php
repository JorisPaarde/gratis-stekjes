<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Vereniging;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerenigingVerborgen extends Notification
{
    public function __construct(
        public readonly Vereniging $vereniging,
        public readonly ?string $reden = null,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $naam = (string) $this->vereniging->naam;
        $site = (string) config('site.name');
        $contact = (string) config('site.contact_email');
        $reden = trim((string) $this->reden);

        $mail = (new MailMessage)
            ->subject('Over je vereniging op '.$site.': '.$naam)
            ->greeting('Hoi,');

        if ($reden !== '') {
            $mail->line('Ik heb “'.$naam.'” verborgen op '.$site.'.')
                ->line($reden);
        } else {
            $mail->line('Ik heb online niet kunnen vinden wat “'.$naam.'” met Gratis planten te maken heeft — dus met gratis planten, stekjes of zaden delen, of tuinieren. Daarom heb ik de vermelding verborgen.');
        }

        $mail->line('Als je het hier niet mee eens bent, laat het dan gerust per mail weten (beantwoord deze mail) en vertel wat jullie wel doen met gratis planten. Dan kijk ik er opnieuw naar.');

        if ($contact !== '') {
            $mail->replyTo($contact, (string) config('site.maker'));
        }

        return $mail->salutation('Groet,'.PHP_EOL.(string) config('site.maker'));
    }
}
