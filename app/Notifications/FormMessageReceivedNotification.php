<?php

namespace App\Notifications;

use App\Models\User;
use App\Support\EmailLocaleResolver;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells the account behind a hub about a new message. The message itself stays in the dashboard.
 */
class FormMessageReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly User $hub,
        private readonly string $formKey,
    ) {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $isEnglish = EmailLocaleResolver::isEnglish(EmailLocaleResolver::resolve(
            data_get($notifiable, 'locale'),
            data_get($notifiable, 'last_login_locale')
        ));
        $page = preg_replace('#^https?://#', '', wayvioAppUrl((string) $this->hub->littlelink_name));

        return (new MailMessage)
            ->subject($isEnglish ? 'New message from your contact form' : 'Neue Nachricht aus deinem Kontaktformular')
            ->line($isEnglish
                ? "The contact form on {$page} has received a new message."
                : "Über das Kontaktformular auf {$page} ist eine neue Nachricht eingegangen.")
            ->line($isEnglish
                ? 'To protect the sender, this email does not contain the message. You can read it in your dashboard.'
                : 'Zum Schutz des Absenders steht die Nachricht nicht in dieser E-Mail. Du liest sie in deinem Dashboard.')
            ->action(
                $isEnglish ? 'Read message' : 'Nachricht lesen',
                wayvioAppUrl(route('forms.dashboard', ['form_key' => $this->formKey, 'page_id' => (int) $this->hub->id], false))
            );
    }
}
