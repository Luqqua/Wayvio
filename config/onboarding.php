<?php

return [
    'checklist' => [
        'enabled' => (bool) env('ONBOARDING_CHECKLIST_ENABLED', true),
        // Accounts created before this date only see the checklist while their page is still unpublished.
        'launched_at' => env('ONBOARDING_CHECKLIST_LAUNCHED_AT', '2026-10-06'),
    ],
];
