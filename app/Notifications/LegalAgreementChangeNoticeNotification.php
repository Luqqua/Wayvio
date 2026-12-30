<?php

namespace App\Notifications;

use App\Support\EmailLocaleResolver;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LegalAgreementChangeNoticeNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $agreementType,
        private readonly string $targetVersion,
        private readonly Carbon $effectiveAt,
        private readonly string $documentUrl,
    ) {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $locale = EmailLocaleResolver::resolve(
            data_get($notifiable, 'locale'),
            data_get($notifiable, 'last_login_locale')
        );
        $isEnglish = EmailLocaleResolver::isEnglish($locale);

        $label = strtolower(trim($this->agreementType)) === 'avv'
            ? 'AVV'
            : 'AGB';
        $englishLabel = $label === 'AVV' ? 'Data Processing Agreement' : 'Terms of Service';
        $supportEmail = trim((string) config('legal.provider.email')) ?: 'support@wayvio.de';
        $settings = (array) config('legal.agreements.' . strtolower($label), []);
        $changes = trim((string) ($settings['changes'][$isEnglish ? 'en' : 'de'] ?? ''));
        $previousVersion = trim((string) ($settings['previous']['version'] ?? ''));
        $documentUrl = $this->documentUrlForLocale($locale);
        $previousUrl = $previousVersion !== '' ? $this->withQueryParam($documentUrl, 'version', $previousVersion) : '';
        $date = displayDate($this->effectiveAt, $isEnglish ? 'en' : 'de');

        // The new version never applies by silence, only with the checkbox at login or at checkout
        if (!$isEnglish) {
            return (new MailMessage())
                ->subject("Unsere {$label} ändern sich: Zustimmung ab {$date}")
                ->greeting('Hallo,')
                ->line("es gibt eine neue Version unserer {$label}: {$this->targetVersion}. Für dich gilt sie erst, wenn du ihr zustimmst.")
                ->lineIf($changes !== '', "Das ist neu: {$changes}")
                ->line("Ab dem {$date} bitten wir dich beim Login um deine Zustimmung. Bis dahin musst du nichts tun.")
                ->line('Stimmst du nicht zu, gilt für dich weiter die bisherige Version und deine Seiten bleiben online. Ins Dashboard kommst du nach dem Login dann aber erst, wenn du zugestimmt hast.')
                ->line("Kündigen oder dein Konto löschen lassen kannst du jederzeit per E-Mail an {$supportEmail}, auch ohne Zustimmung.")
                ->action("Neue {$label} ansehen", $documentUrl)
                ->lineIf($previousUrl !== '', "Bisherige Version {$previousVersion}: [{$previousUrl}]({$previousUrl})");
        }

        return (new MailMessage())
            ->subject("Our {$englishLabel} are changing: consent from {$date}")
            ->greeting('Hi,')
            ->line("There is a new version of our {$englishLabel}: {$this->targetVersion}. It only applies to you once you agree to it.")
            ->lineIf($changes !== '', "What is new: {$changes}")
            ->line("From {$date} we will ask for your consent when you log in. You do not have to do anything until then.")
            ->line('If you do not agree, the previous version continues to apply to you and your pages stay online. From that day, however, the dashboard opens after login only once you have agreed.')
            ->line("You can cancel or have your account deleted at any time by e-mail to {$supportEmail}, even without agreeing.")
            ->action("View the new {$englishLabel}", $documentUrl)
            ->lineIf($previousUrl !== '', "Previous version {$previousVersion}: [{$previousUrl}]({$previousUrl})");
    }

    private function documentUrlForLocale(string $locale): string
    {
        if (!EmailLocaleResolver::isEnglish($locale)) {
            return $this->documentUrl;
        }

        return $this->withQueryParam($this->documentUrl, 'legal_lang', 'en');
    }

    private function withQueryParam(string $url, string $key, string $value): string
    {
        $parts = parse_url($url);
        if (!is_array($parts)) {
            return $url;
        }

        $query = [];
        parse_str((string) ($parts['query'] ?? ''), $query);
        $query[$key] = $value;

        $scheme = isset($parts['scheme']) ? $parts['scheme'] . '://' : '';
        $host = $parts['host'] ?? '';
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $user = $parts['user'] ?? '';
        $pass = isset($parts['pass']) ? ':' . $parts['pass'] : '';
        $auth = $user !== '' ? $user . $pass . '@' : '';
        $path = $parts['path'] ?? '';
        $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        $queryString = http_build_query($query);
        $querySegment = $queryString !== '' ? '?' . $queryString : '';

        return $scheme . $auth . $host . $port . $path . $querySegment . $fragment;
    }
}
