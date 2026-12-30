@php
    $dayOrder = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    $defaults = [
        'group_days' => true,
        'preset' => 'clean',
        'days' => [
            'monday' => ['open' => true, 'slots' => [['09:00', '18:00']]],
            'tuesday' => ['open' => true, 'slots' => [['09:00', '12:00'], ['14:00', '18:00']]],
            'wednesday' => ['open' => false, 'slots' => []],
            'thursday' => ['open' => true, 'slots' => [['09:00', '18:00']]],
            'friday' => ['open' => true, 'slots' => [['09:00', '18:00']]],
            'saturday' => ['open' => true, 'slots' => [['10:00', '14:00']]],
            'sunday' => ['open' => false, 'slots' => []],
        ],
    ];

    $toBool = static function ($value, bool $default = false): bool {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return ((int) $value) === 1;
        }

        if (is_string($value)) {
            $normalized = strtolower(trim($value));
            if (in_array($normalized, ['1', 'true', 'on', 'yes'], true)) {
                return true;
            }
            if (in_array($normalized, ['0', 'false', 'off', 'no', ''], true)) {
                return false;
            }
        }

        return $default;
    };

    $resolveLocale = static function ($value, ?string $default = null): string {
        $supported = array_values(array_filter((array) config('app.supported_locales', []), 'strlen'));
        $fallback = (string) config('app.fallback_locale', 'en');
        $defaultLocale = $default ?: app()->getLocale();
        $defaultLocale = is_string($defaultLocale) && trim($defaultLocale) !== '' ? trim($defaultLocale) : $fallback;

        $supportedMap = [];
        foreach ($supported as $locale) {
            $supportedMap[strtolower((string) $locale)] = (string) $locale;
        }

        $normalize = static function ($candidate) use ($supportedMap): ?string {
            if (!is_string($candidate) && !is_numeric($candidate)) {
                return null;
            }

            $normalized = strtolower(trim((string) $candidate));
            if ($normalized === '') {
                return null;
            }

            if (isset($supportedMap[$normalized])) {
                return $supportedMap[$normalized];
            }

            $base = strtolower((string) strtok($normalized, '-'));
            if ($base !== '' && isset($supportedMap[$base])) {
                return $supportedMap[$base];
            }

            return null;
        };

        return $normalize($value)
            ?? $normalize($defaultLocale)
            ?? $fallback;
    };

    $normalizeTime = static function ($value): ?string {
        if ($value === null) {
            return null;
        }

        $time = trim((string) $value);
        if ($time === '') {
            return null;
        }

        return preg_match('/^(?:[01]\\d|2[0-3]):[0-5]\\d$/', $time) === 1 ? $time : null;
    };

    $minutesFromTime = static function (string $time): int {
        [$hours, $minutes] = explode(':', $time);

        return ((int) $hours * 60) + (int) $minutes;
    };

    $normalizeSlots = static function ($rawSlots) use ($normalizeTime, $minutesFromTime): array {
        if (!is_array($rawSlots)) {
            return [];
        }

        $slots = [];
        foreach ($rawSlots as $slot) {
            if (count($slots) >= 2 || !is_array($slot)) {
                continue;
            }

            $from = $normalizeTime($slot['from'] ?? ($slot[0] ?? null));
            $to = $normalizeTime($slot['to'] ?? ($slot[1] ?? null));
            if ($from === null || $to === null) {
                continue;
            }

            if ($minutesFromTime($to) <= $minutesFromTime($from)) {
                continue;
            }

            $slots[] = [$from, $to];
        }

        return $slots;
    };

    $rawOpeningHours = is_array($link->opening_hours ?? null) ? $link->opening_hours : [];
    // Always prefer the active page locale so labels like "Closed" follow current language.
    $openingHoursLocale = $resolveLocale(app()->getLocale(), $rawOpeningHours['locale'] ?? null);

    $dayLabels = [
        'monday' => trans('messages.opening_hours.day.monday', [], $openingHoursLocale),
        'tuesday' => trans('messages.opening_hours.day.tuesday', [], $openingHoursLocale),
        'wednesday' => trans('messages.opening_hours.day.wednesday', [], $openingHoursLocale),
        'thursday' => trans('messages.opening_hours.day.thursday', [], $openingHoursLocale),
        'friday' => trans('messages.opening_hours.day.friday', [], $openingHoursLocale),
        'saturday' => trans('messages.opening_hours.day.saturday', [], $openingHoursLocale),
        'sunday' => trans('messages.opening_hours.day.sunday', [], $openingHoursLocale),
    ];

    $dayShortLabels = [
        'monday' => trans('messages.opening_hours.day_short.monday', [], $openingHoursLocale),
        'tuesday' => trans('messages.opening_hours.day_short.tuesday', [], $openingHoursLocale),
        'wednesday' => trans('messages.opening_hours.day_short.wednesday', [], $openingHoursLocale),
        'thursday' => trans('messages.opening_hours.day_short.thursday', [], $openingHoursLocale),
        'friday' => trans('messages.opening_hours.day_short.friday', [], $openingHoursLocale),
        'saturday' => trans('messages.opening_hours.day_short.saturday', [], $openingHoursLocale),
        'sunday' => trans('messages.opening_hours.day_short.sunday', [], $openingHoursLocale),
    ];

    $openingHours = [
        'group_days' => $toBool($rawOpeningHours['group_days'] ?? $defaults['group_days'], true),
        'preset' => normalizeContentBlockStyle($rawOpeningHours['preset'] ?? $defaults['preset'], 'clean'),
        'days' => [],
    ];

    $rawDays = is_array($rawOpeningHours['days'] ?? null) ? $rawOpeningHours['days'] : [];
    foreach ($dayOrder as $dayKey) {
        $defaultDay = $defaults['days'][$dayKey];
        $dayInput = is_array($rawDays[$dayKey] ?? null) ? $rawDays[$dayKey] : $defaultDay;

        $open = $toBool($dayInput['open'] ?? $defaultDay['open'], $defaultDay['open']);
        $slotsSource = array_key_exists('slots', $dayInput) ? $dayInput['slots'] : $defaultDay['slots'];
        $slots = $normalizeSlots($slotsSource);

        if (!$open) {
            $openingHours['days'][$dayKey] = ['open' => false, 'slots' => []];
            continue;
        }

        if (count($slots) === 0) {
            $openingHours['days'][$dayKey] = ['open' => false, 'slots' => []];
            continue;
        }

        $openingHours['days'][$dayKey] = ['open' => true, 'slots' => $slots];
    }

    $formatSlots = static function (array $slots): string {
        $parts = [];
        foreach ($slots as $slot) {
            if (!is_array($slot) || count($slot) < 2) {
                continue;
            }

            $parts[] = $slot[0] . ' – ' . $slot[1];
        }

        return implode(', ', $parts);
    };

    $dayDisplayText = static function (array $dayData) use ($formatSlots, $openingHoursLocale): string {
        if (!($dayData['open'] ?? false)) {
            return trans('messages.opening_hours.closed', [], $openingHoursLocale);
        }

        return $formatSlots(is_array($dayData['slots'] ?? null) ? $dayData['slots'] : []);
    };

    $daySignature = static function (array $dayData): string {
        if (!($dayData['open'] ?? false)) {
            return 'closed';
        }

        return 'slots:' . json_encode(array_values($dayData['slots'] ?? []));
    };

    $rows = [];
    if ($openingHours['group_days']) {
        $currentRow = null;

        foreach ($dayOrder as $index => $dayKey) {
            $dayData = $openingHours['days'][$dayKey];
            $signature = $daySignature($dayData);

            if ($currentRow === null || $currentRow['signature'] !== $signature) {
                if ($currentRow !== null) {
                    $rows[] = $currentRow;
                }

                $currentRow = [
                    'signature' => $signature,
                    'start_index' => $index,
                    'end_index' => $index,
                    'start_day' => $dayKey,
                    'end_day' => $dayKey,
                    'display' => $dayDisplayText($dayData),
                ];
            } else {
                $currentRow['end_index'] = $index;
                $currentRow['end_day'] = $dayKey;
            }
        }

        if ($currentRow !== null) {
            $rows[] = $currentRow;
        }
    } else {
        foreach ($dayOrder as $index => $dayKey) {
            $dayData = $openingHours['days'][$dayKey];
            $rows[] = [
                'signature' => $daySignature($dayData),
                'start_index' => $index,
                'end_index' => $index,
                'start_day' => $dayKey,
                'end_day' => $dayKey,
                'display' => $dayDisplayText($dayData),
            ];
        }
    }

    foreach ($rows as $rowIndex => $row) {
        if ($row['start_index'] === $row['end_index']) {
            $rows[$rowIndex]['label'] = $dayLabels[$row['start_day']];
            continue;
        }

        $rows[$rowIndex]['label'] = $dayShortLabels[$row['start_day']] . ' – ' . $dayShortLabels[$row['end_day']];
    }
@endphp

@if(count($rows) > 0)
<dl class="hub-card is-{{ $openingHours['preset'] }}" data-opening-hours-block aria-label="{{ trans('messages.opening_hours.aria_label', [], $openingHoursLocale) }}">
    @foreach($rows as $row)
    <div class="hub-hours hub-row">
        <dt>{{ $row['label'] }}</dt>
        <dd>{{ $row['display'] }}</dd>
    </div>
    @endforeach
</dl>
@endif
