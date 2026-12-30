<?php

$firstSet = static function (string ...$names): ?string {
    foreach ($names as $name) {
        $value = trim((string) env($name));
        if ($value !== '') {
            return $value;
        }
    }

    return null;
};

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'facebook' => [
        'client_id'     => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect'      => env('FACEBOOK_CALLBACK_URL'),
    ],
    'twitter' => [
        'client_id'     => env('TWITTER_CLIENT_ID'),
        'client_secret' => env('TWITTER_CLIENT_SECRET'),
        'redirect'      => env('TWITTER_CALLBACK_URL'),
    ],
    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_CALLBACK_URL'),
    ],
    'github' => [
        'client_id' => env('GITHUB_CLIENT_ID'),
        'client_secret' => env('GITHUB_CLIENT_SECRET'),
        'redirect' => 'http://example.com/callback-url',
    ],

    'captcha' => [
        'provider' => trim((string) env('CAPTCHA_PROVIDER', '')) !== ''
            ? trim((string) env('CAPTCHA_PROVIDER', ''))
            : (env('TURNSTILE_SECRET') || env('TURNSTILE_SECRET_REGISTER') || env('TURNSTILE_SECRET_LOGIN') || env('TURNSTILE_SECRET_PASSWORD_RESET') || env('TURNSTILE_SECRET_REPORT') || env('TURNSTILE_SECRET_CONTRACT') || env('TURNSTILE_SECRET_FORMS_IMPRINT_CONTACT') || env('TURNSTILE_SECRET_FORMS_HUB_CONTACT_BLOCK')
                ? 'turnstile'
                : (env('HCAPTCHA_SECRET') ? 'hcaptcha' : (env('RECAPTCHA_SECRET') ? 'recaptcha' : null))),
        // One set of keys anywhere switches the captcha on everywhere. So the general keys take the first ones that are
        // set, otherwise the login would ask for a captcha that it does not show.
        'sitekey' => $firstSet(
            'CAPTCHA_SITE_KEY', 'TURNSTILE_SITE_KEY', 'HCAPTCHA_SITE_KEY', 'HCAPTCHA_SITEKEY', 'RECAPTCHA_SITE_KEY',
            'TURNSTILE_SITE_KEY_REGISTER', 'TURNSTILE_SITE_KEY_LOGIN', 'TURNSTILE_SITE_KEY_PASSWORD_RESET', 'TURNSTILE_SITE_KEY_REPORT',
            'TURNSTILE_SITE_KEY_CONTRACT', 'TURNSTILE_SITE_KEY_FORMS_IMPRINT_CONTACT', 'TURNSTILE_SITE_KEY_FORMS_HUB_CONTACT_BLOCK',
        ),
        'sitekeys' => [
            'register' => env(
                'CAPTCHA_SITE_KEY_REGISTER',
                env('TURNSTILE_SITE_KEY_REGISTER', env('CAPTCHA_SITE_KEY'))
            ),
            'login' => env(
                'CAPTCHA_SITE_KEY_LOGIN',
                env('TURNSTILE_SITE_KEY_LOGIN', env('CAPTCHA_SITE_KEY'))
            ),
            'password_reset' => env(
                'CAPTCHA_SITE_KEY_PASSWORD_RESET',
                env('TURNSTILE_SITE_KEY_PASSWORD_RESET', env('CAPTCHA_SITE_KEY'))
            ),
            'report' => env(
                'CAPTCHA_SITE_KEY_REPORT',
                env('TURNSTILE_SITE_KEY_REPORT', env('CAPTCHA_SITE_KEY'))
            ),
            'contract' => env(
                'CAPTCHA_SITE_KEY_CONTRACT',
                env('TURNSTILE_SITE_KEY_CONTRACT', env('CAPTCHA_SITE_KEY'))
            ),
            'forms_imprint_contact' => env(
                'CAPTCHA_SITE_KEY_FORMS_IMPRINT_CONTACT',
                env('TURNSTILE_SITE_KEY_FORMS_IMPRINT_CONTACT', env('CAPTCHA_SITE_KEY'))
            ),
            'forms_hub_contact_block' => env(
                'CAPTCHA_SITE_KEY_FORMS_HUB_CONTACT_BLOCK',
                env('TURNSTILE_SITE_KEY_FORMS_HUB_CONTACT_BLOCK', env('CAPTCHA_SITE_KEY'))
            ),
        ],
        'secrets' => [
            'register' => env(
                'CAPTCHA_SECRET_KEY_REGISTER',
                env('TURNSTILE_SECRET_REGISTER', env('CAPTCHA_SECRET_KEY'))
            ),
            'login' => env(
                'CAPTCHA_SECRET_KEY_LOGIN',
                env('TURNSTILE_SECRET_LOGIN', env('CAPTCHA_SECRET_KEY'))
            ),
            'password_reset' => env(
                'CAPTCHA_SECRET_KEY_PASSWORD_RESET',
                env('TURNSTILE_SECRET_PASSWORD_RESET', env('CAPTCHA_SECRET_KEY'))
            ),
            'report' => env(
                'CAPTCHA_SECRET_KEY_REPORT',
                env('TURNSTILE_SECRET_REPORT', env('CAPTCHA_SECRET_KEY'))
            ),
            'contract' => env(
                'CAPTCHA_SECRET_KEY_CONTRACT',
                env('TURNSTILE_SECRET_CONTRACT', env('CAPTCHA_SECRET_KEY'))
            ),
            'forms_imprint_contact' => env(
                'CAPTCHA_SECRET_KEY_FORMS_IMPRINT_CONTACT',
                env('TURNSTILE_SECRET_FORMS_IMPRINT_CONTACT', env('CAPTCHA_SECRET_KEY'))
            ),
            'forms_hub_contact_block' => env(
                'CAPTCHA_SECRET_KEY_FORMS_HUB_CONTACT_BLOCK',
                env('TURNSTILE_SECRET_FORMS_HUB_CONTACT_BLOCK', env('CAPTCHA_SECRET_KEY'))
            ),
        ],
        'secret' => $firstSet(
            'CAPTCHA_SECRET_KEY', 'TURNSTILE_SECRET', 'HCAPTCHA_SECRET', 'RECAPTCHA_SECRET',
            'TURNSTILE_SECRET_REGISTER', 'TURNSTILE_SECRET_LOGIN', 'TURNSTILE_SECRET_PASSWORD_RESET', 'TURNSTILE_SECRET_REPORT',
            'TURNSTILE_SECRET_CONTRACT', 'TURNSTILE_SECRET_FORMS_IMPRINT_CONTACT', 'TURNSTILE_SECRET_FORMS_HUB_CONTACT_BLOCK',
        ),
    ],

];
