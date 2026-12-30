<?php

namespace App\Services\Contract;

use App\Models\UserData;

/**
 * The number that a customer names when writing to support. It is random and stored once, so it never changes.
 */
final class CustomerNumber
{
    private const KEY = 'customer_number';

    /** Without I, L, O and U, which are easily misread. */
    private const ALPHABET = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';

    /**
     * An account gets its number the first time it is needed.
     */
    public static function of(int $userId): ?string
    {
        $stored = UserData::getData($userId, self::KEY);

        return is_string($stored) && $stored !== 'null' ? $stored : UserData::saveOnce($userId, self::KEY, self::random());
    }

    private static function random(): string
    {
        $characters = array_map(static fn (): string => self::ALPHABET[random_int(0, 31)], range(1, 8));

        return 'WV-' . implode('', array_slice($characters, 0, 4)) . '-' . implode('', array_slice($characters, 4));
    }
}
