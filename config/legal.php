<?php

return [
    'provider' => [
        'name' => trim((string) env('LEGAL_PROVIDER_NAME', '')),
        'address' => trim((string) env('LEGAL_PROVIDER_ADDRESS', '')),
        'email' => trim((string) env('LEGAL_PROVIDER_EMAIL', '')),
        // Belongs to the withdrawal notice and to the e-mail after a purchase. While it is empty, both show a marked gap.
        'phone' => '',
        // Named in the e-mail after a purchase, the same as in section 1 of the terms.
        'contract_partner' => '[NAME, ADDRESS]',
    ],
    'agreements' => [
        'agb' => [
            'label' => 'AGB',
            // Version and checksums belong to the text and are not read from the .env. A value left there would name the new text by the old version.
            'version' => 'v2.2',
            'url' => '/pages/agb',
            'text_file' => env('LEGAL_AGB_TEXT_FILE', '../legal_docs/wayvio_agb.txt'),
            'sha256' => 'b11cf80614c2a470245b65da9c978061cd0e6ad3c8d8be417797e230700236c7',
            'text_file_en' => env('LEGAL_AGB_TEXT_FILE_EN', '../legal_docs/wayvio_agb_en.txt'),
            'sha256_en' => 'e40e21483d7d7744f44be61eeda6adc0dd990edbe26af9aa01278dd971cfe389',
            // What this version changes. Shown on the page, in the e-mail and at login.
            'changes' => [
                'de' => 'Eigene Domains gibt es ab dem Tarif Pro, in Version v2.1 stand „ab Basic“ (Abschnitt 2.2). Neu gefasst sind Gewährleistung und Aktualisierungen (2.4), die Kündigung über „Verträge hier kündigen“, auch zu einem späteren Datum (5.2), und das Widerrufsrecht (§ 11). Alles andere ist gleich geblieben.',
                'en' => 'Custom domains are available from the Pro plan, version v2.1 said “from Basic plan” (section 2.2). Statutory warranty and updates (2.4), termination via “Cancel contracts here”, also for a later date (5.2), and the right of withdrawal (section 11) have been reworded. Everything else has stayed the same.',
            ],
            // Still applies to accounts that have not agreed to the current version. Its files must not change any more.
            // Login lets these accounts in without a question until legal:require-current has set a date for them.
            'previous' => [
                'version' => 'v2.1',
                'text_file' => '../legal_docs/wayvio_agb_v2.1.txt',
                'sha256' => '2fe217f2ebac04e6382b928d1aeb0c48b98c274fec30b63cfa0c494343d22abe',
                'text_file_en' => '../legal_docs/wayvio_agb_v2.1_en.txt',
                'sha256_en' => '27c8109bef0ce40949ffedbbd2c4f271724f1046044d73fa0eaa1c9c94b1aeb1',
            ],
        ],
        'avv' => [
            'label' => 'AVV',
            'version' => env('LEGAL_AVV_VERSION', 'v1.9'),
            'url' => '/pages/avv',
            'text_file' => env('LEGAL_AVV_TEXT_FILE', '../legal_docs/wayvio_avv.txt'),
            'sha256' => env('LEGAL_AVV_SHA256', '7e2b7b4cb8ad395b37ec1003845f0d77c260f1bde6ee42ee6bfc1a3eaca00250'),
            'text_file_en' => env('LEGAL_AVV_TEXT_FILE_EN', '../legal_docs/wayvio_avv_en.txt'),
            'sha256_en' => env('LEGAL_AVV_SHA256_EN', 'db892e26b4be54a62bfebaa3593fa0d0aa5cdbd2f03db06a471687eb38dc016e'),
        ],
    ],
    'documents' => [
        'withdrawal' => [
            'version' => 'v1.0',
            'text_file' => '../legal_docs/wayvio_widerruf.txt',
            'text_file_en' => '../legal_docs/wayvio_widerruf_en.txt',
        ],
        'privacy' => [
            'label' => 'Datenschutzerklärung',
            'version' => env('LEGAL_PRIVACY_VERSION', 'v1.9'),
            'text_file' => env('LEGAL_PRIVACY_TEXT_FILE', '../legal_docs/wayvio_datenschutz.txt'),
            'sha256' => env('LEGAL_PRIVACY_SHA256', 'c6e651171ea74c029bc329e2c8b8bc3708260b7bc74da21bc9eb2db8d4952a7e'),
            'text_file_en' => env('LEGAL_PRIVACY_TEXT_FILE_EN', '../legal_docs/wayvio_datenschutz_en.txt'),
            'sha256_en' => env('LEGAL_PRIVACY_SHA256_EN', '31c965f56eb54a1eb8753721e3090dc3a266c18d322b404481eac9e07ae70429'),
        ],
        'imprint' => [
            'label' => 'Impressum',
            'version' => env('LEGAL_IMPRINT_VERSION', '2026-05'),
            'text_file' => env('LEGAL_IMPRINT_TEXT_FILE', '../legal_docs/wayvio_impressum.txt'),
            'sha256' => env('LEGAL_IMPRINT_SHA256', '98bd6bd5314efa7ff32b77e9a80b5ff29da09f663f621f0ec966f5664e8b6e68'),
            'text_file_en' => env('LEGAL_IMPRINT_TEXT_FILE_EN', '../legal_docs/wayvio_impressum_en.txt'),
            'sha256_en' => env('LEGAL_IMPRINT_SHA256_EN', '9a594aa40c7e352c02d6f5c0bbcea7c325669fa003764a286a006432fe134cb7'),
        ],
    ],
];
