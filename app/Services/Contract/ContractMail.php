<?php

namespace App\Services\Contract;

use App\Services\Compliance\LegalAgreementTextService;
use App\Support\EmailLocaleResolver;
use Carbon\Carbon;
use Illuminate\Notifications\Messages\MailMessage;
use RuntimeException;

/**
 * Mails that prove something about a contract. Everything a customer typed appears in them as plain text.
 */
class ContractMail
{
    private readonly string $locale;

    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(private readonly array $payload)
    {
        $this->locale = EmailLocaleResolver::resolve($this->value('locale'));
    }

    /**
     * Confirms an order or an upgrade, with the withdrawal notice and the terms.
     */
    public function confirmation(bool $isUpgrade): MailMessage
    {
        $slug = $this->value('plan_slug');
        $hubCount = $slug === 'agency' ? (int) $this->payload['hub_count'] : null;
        $currency = $this->value('currency') ?: 'EUR';
        $version = (string) config('legal.agreements.agb.version');
        $email = self::supportEmail();

        return (new MailMessage)
            ->subject($this->text($isUpgrade ? 'confirmation.subject_upgrade' : 'confirmation.subject_order'))
            ->markdown('emails.contract-confirmation', [
                'greeting' => $this->greeting(),
                'texts' => (array) __('contract.confirmation', [], $this->locale),
                'lifted' => $this->value('lifted_cancellation_at') === ''
                    ? null
                    : $this->text('order.lifts_cancellation', ['date' => displayDate(Carbon::parse($this->value('lifted_cancellation_at')), $this->locale)]),
                'contract' => $this->labelled(array_filter([
                    'plan' => $this->value('plan_name'),
                    'service' => PlanOffer::service($slug, $hubCount, $this->locale),
                    'price' => $this->text('confirmation.price', ['price' => displayPrice(PlanOffer::monthlyCents($slug, $hubCount), $currency, $this->locale)]),
                    'charged' => $isUpgrade
                        ? $this->text('confirmation.charged', ['price' => displayPrice((int) ($this->payload['charged_cents'] ?? $this->payload['amount_cents']), $currency, $this->locale)])
                        : null,
                    'start' => displayDate(Carbon::parse($this->value('ordered_at') ?: 'now'), $this->locale),
                    'term' => $this->text('confirmation.term', ['date' => displayDate(Carbon::parse($this->value('current_period_end')), $this->locale)]),
                    'cancellation' => $this->text('confirmation.cancellation', ['email' => $email]),
                    'customer_number' => $this->value('customer_number'),
                ])),
                'partner' => implode("\n", [
                    config('legal.provider.contract_partner'),
                    $this->text('labels.phone') . ': ' . (config('legal.provider.phone') ?: '[TELEFONNUMMER FEHLT]'),
                    $email,
                ]),
                'terms' => $this->text('confirmation.terms', ['version' => $version]),
                'notice' => $this->withdrawalNotice(),
            ])
            ->attachData("\u{FEFF}" . $this->legalText('agb'), $this->text('confirmation.terms_file', ['version' => $version]), ['mime' => 'text/plain']);
    }

    /**
     * Confirms the receipt of a declaration, with its content, date and time. Someone else may have sent it: what it does
     * and how to take it back comes first.
     */
    public function receipt(string $kind): MailMessage
    {
        $declaration = new ContractDeclaration($kind, $this->payload, $this->locale);

        return $this->declarationMail(
            $declaration->subject(),
            $declaration->rows(),
            lead: [$declaration->outcome(), $this->notYou(), ...$this->alsoLifted()],
            before: $declaration->paragraphs(),
            title: $declaration->title(),
        );
    }

    /**
     * The answer to a declaration without a login for an account that has nothing to cancel or to withdraw from here.
     */
    public function missing(): MailMessage
    {
        $kind = $this->value('kind');
        $rows = (new ContractDeclaration($kind, $this->payload, $this->locale))->rows();

        return $this->declarationMail($this->text("missing.{$kind}"), $rows, lead: [
            $this->text(empty($this->payload['is_individual']) ? 'none' : 'individual', ['email' => self::supportEmail()]),
        ]);
    }

    /**
     * Shortly before the end of a contract that was cancelled without a login, in case the first mail was missed.
     */
    public function reminder(): MailMessage
    {
        $replace = [
            'contract' => $this->value('contract'),
            'date' => displayDate(Carbon::parse($this->value('ends_at')), $this->locale),
            'days' => (string) config('billing.lifecycle.downgrade_retention_days'),
        ];

        return $this->declarationMail($this->text('reminder.title', $replace), $this->labelled(['customer_number' => $this->value('customer_number')]), lead: [
            $this->text('reminder.text', $replace),
            $this->text("reminder.locked.{$this->value('plan_slug')}", $replace),
            $this->text('reminder.take_back'),
        ]);
    }

    public function withdrawalForSupport(): MailMessage
    {
        $refundUntil = displayDate(Carbon::parse($this->value('received_at'))->addDays(14), 'de');

        return $this->declarationMail(
            "Widerruf: Konto {$this->value('account')}, {$this->value('plan')}",
            $this->supportRows(),
            after: [
                ...$this->waitFirst(),
                "Zu tun: 1. Frist prüfen. 2. In Stripe das Abo beenden und alles erstatten, spätestens bis {$refundUntil}. 3. Dem Kunden antworten.",
            ],
        );
    }

    /**
     * Nobody gets an answer to the address that was typed: it may belong to someone who has nothing to do with it.
     */
    public function unassignedForSupport(): MailMessage
    {
        $kind = $this->value('kind');

        return $this->declarationMail(
            ($kind === ContractDeclaration::WITHDRAWAL ? 'Widerruf' : 'Kündigung') . ' ohne passendes Konto',
            [
                ...(new ContractDeclaration($kind, $this->payload, 'de'))->rows(),
                'Eingang' => displayDateTime(Carbon::parse($this->value('received_at')), 'de'),
            ],
            after: [
                'Zu dieser E-Mail-Adresse gibt es kein Konto. Der Absender hat keine E-Mail bekommen.',
                'Zu tun: Passt der Name zu einem Kunden, ihn über seine Konto-Adresse fragen. Sonst nichts.',
            ],
        );
    }

    public function individualForSupport(): MailMessage
    {
        $kind = $this->value('kind');

        return $this->declarationMail(
            ($kind === ContractDeclaration::WITHDRAWAL ? 'Widerruf' : 'Kündigung') . " eines individuellen Tarifs: Konto {$this->value('account')}, {$this->value('plan')}",
            [
                'Konto' => $this->value('account'),
                'Tarif' => $this->value('plan'),
                ...(new ContractDeclaration($kind, $this->payload, 'de'))->rows(),
                'Eingang' => displayDateTime(Carbon::parse($this->value('received_at')), 'de'),
            ],
            after: [
                'Der Tarif ist von Hand vergeben und läuft unverändert weiter. Der Kunde hat eine E-Mail bekommen, dass er dir dazu schreiben soll.',
                'Zu tun: Ihn an seiner Konto-Adresse fragen, ob das von ihm ist. Jeder kann das Formular mit seiner E-Mail-Adresse abschicken. Dann das Ende mit ihm klären, den Tarif von Hand umstellen und den Fall im Admin unter „Contract Cases“ auf „Done“ setzen.',
            ],
        );
    }

    public function terminationForSupport(): MailMessage
    {
        $declaration = new ContractDeclaration(ContractDeclaration::TERMINATION, $this->payload, 'de');
        $isExtraordinary = $this->value('type') === 'extraordinary';
        $isScheduled = $this->value('is_scheduled') !== '';
        $toldEnd = $this->value('ends_at');
        $wantedDay = $this->value('end_on');

        return $this->declarationMail(
            ($isExtraordinary ? 'Außerordentliche Kündigung prüfen' : 'Kündigung von Hand eintragen') . ": Konto {$this->value('account')}, {$this->value('plan')}",
            [
                ...$this->supportRows(),
                ...array_diff_key($declaration->rows(), ['Vertrag' => true, 'Vertragsende' => true]),
                'Ende in Stripe' => $isScheduled ? 'vorgemerkt' : 'nicht vorgemerkt',
                ...($toldEnd === '' ? [] : ['Dem Kunden genanntes Ende' => displayDate(Carbon::parse($toldEnd), 'de')]),
            ],
            after: array_filter([
                match (true) {
                    $isScheduled => null,
                    $wantedDay !== '' && $toldEnd === '' => 'Zu tun: Sobald Stripe wieder erreichbar ist, noch einmal zum ' . displayDate(Carbon::parse($wantedDay), 'de')
                        . ' kündigen, auf ' . route('contract.cancel') . ' mit Name und E-Mail des Kunden. Wayvio trägt dann das richtige Ende ein und schreibt es ihm. Nicht direkt in Stripe, dort entsteht leicht ein Teilmonat.',
                    default => 'Zu tun: In Stripe zum Monatsende kündigen. Endet der Vertrag dort schon früher, bleibt es dabei.' . ($toldEnd === '' ? ' Dem Kunden das Vertragsende schreiben.' : ''),
                },
                ...($isExtraordinary ? $this->waitFirst() : []),
                $isExtraordinary ? 'Zu tun: Grund prüfen. Reicht er aus, in Stripe das Abo sofort beenden und die restlichen Tage erstatten. Dem Kunden das Ergebnis schreiben.' : null,
            ]),
        );
    }

    public static function supportEmail(): string
    {
        return (string) config('legal.provider.email') ?: 'support@wayvio.de';
    }

    /**
     * What support has to know about the contract. Always in German, these mails stay inside Wayvio.
     *
     * @return array<string, string>
     */
    private function supportRows(): array
    {
        $date = fn (string $key, string $missing): string => $this->value($key) === '' ? $missing : displayDate(Carbon::parse($this->value($key)), 'de');

        return [
            'Konto' => $this->value('account'),
            'Kundennummer' => $this->value('customer_number') ?: '–',
            'Name' => $this->value('name'),
            'E-Mail' => $this->value('email'),
            'Ausgewiesen durch' => empty($this->payload['is_guest']) ? 'Login' : 'nur E-Mail-Adresse',
            'Tarif' => $this->value('plan'),
            'Hubs' => $this->value('hubs'),
            'Gekauft am' => $date('bought_at', 'nicht bekannt, siehe Stripe'),
            'Letztes Upgrade am' => $date('upgraded_at', 'keins bekannt'),
            'Eingang' => displayDateTime(Carbon::parse($this->value('received_at')), 'de'),
            'Stripe-Kunde' => $this->value('stripe_customer_id') ?: '–',
            'Stripe-Abo' => $this->value('stripe_subscription_id') ?: '–',
        ];
    }

    /**
     * Anyone can send a declaration with the address of a customer. The customer gets the time to say so.
     *
     * @return list<string>
     */
    private function waitFirst(): array
    {
        return empty($this->payload['is_guest']) ? [] : ['Zuerst: Drei Tage warten, ob sich der Kunde meldet. Dann erst beenden und erstatten.'];
    }

    private function notYou(): string
    {
        return match (true) {
            $this->value('take_back_url') === '' => $this->text('not_you.write', ['email' => self::supportEmail()]),
            empty($this->payload['is_guest']) => $this->text('not_you.take_back'),
            default => $this->text('not_you.take_back_guest'),
        };
    }

    /**
     * Taking back this cancellation lifts the earlier one too, which the customer may have sent.
     *
     * @return list<string>
     */
    private function alsoLifted(): array
    {
        return $this->value('take_back_url') === '' || $this->value('first_ends_at') === ''
            ? []
            : [$this->text('take_back.replaced_end', ['date' => displayDate(Carbon::parse($this->value('first_ends_at')), $this->locale)])];
    }

    /**
     * The button to take back a cancellation stands below the first texts, if this mail may have it.
     *
     * @param array<string, string> $rows
     * @param list<string> $lead
     * @param list<string> $before
     * @param list<string> $after
     */
    private function declarationMail(string $subject, array $rows, array $lead = [], array $before = [], array $after = [], ?string $title = null): MailMessage
    {
        return (new MailMessage)
            ->subject($subject)
            ->markdown('emails.contract-declaration', [
                'title' => $title ?? $subject,
                'lead' => $lead,
                'takeBackUrl' => $this->value('take_back_url'),
                'takeBack' => $this->text('termination.take_back'),
                'before' => $before,
                'rows' => $rows,
                'after' => $after,
            ]);
    }

    /**
     * The notice without its title, as a list of headings and paragraphs.
     *
     * @return list<array{isHeading: bool, text: string}>
     */
    private function withdrawalNotice(): array
    {
        $blocks = array_slice(preg_split('/\n{2,}/', $this->legalText('withdrawal')), 1);

        return array_map(static fn (string $block): array => [
            'isHeading' => mb_strlen($block) < 40 && ! str_starts_with($block, '('),
            'text' => $block,
        ], $blocks);
    }

    private function legalText(string $type): string
    {
        return app(LegalAgreementTextService::class)->loadAgreementText($type, $this->locale)['text']
            ?? throw new RuntimeException("The legal text {$type} is not readable.");
    }

    /**
     * @param array<string, string> $rows
     * @return array<string, string>
     */
    private function labelled(array $rows): array
    {
        return array_combine(array_map(fn (string $key): string => $this->text("labels.{$key}"), array_keys($rows)), $rows);
    }

    private function greeting(): string
    {
        $name = $this->value('user_name');

        return $name === '' ? $this->text('greeting_without_name') : $this->text('greeting', ['name' => $name]);
    }

    private function value(string $key): string
    {
        return trim((string) ($this->payload[$key] ?? ''));
    }

    /**
     * @param array<string, string> $replace
     */
    private function text(string $key, array $replace = []): string
    {
        return __("contract.{$key}", $replace, $this->locale);
    }
}
