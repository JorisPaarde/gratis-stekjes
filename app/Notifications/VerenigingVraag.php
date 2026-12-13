<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Vereniging;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerenigingVraag extends Notification
{
    public function __construct(
        public readonly Vereniging $vereniging,
        public readonly string $vraag,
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

        $mail = (new MailMessage)
            ->subject('Korte vraag over je vereniging op '.$site)
            ->greeting('Hoi,')
            ->line('Je hebt “'.$naam.'” toegevoegd op '.$site.'. Ik heb daar een korte vraag over:')
            ->line($this->vraag)
            ->line('Je kunt gewoon op deze mail antwoorden; dan lees ik het terug.');

        if ($contact !== '') {
            $mail->replyTo($contact, (string) config('site.maker'));
        }

        return $mail->salutation('Groet,'.PHP_EOL.(string) config('site.maker'));
    }
}
