<?php

namespace App\Services\Hubs;

use App\Models\Link;
use App\Models\UserData;

/**
 * Which hubs lack an imprint or a privacy policy. Asks for all of them at once, an agency can have a hundred.
 */
class HubLegalDocuments
{
    /**
     * An imprint counts when its block is visible, a privacy policy when it is saved.
     *
     * @param  list<int>  $hubUserIds
     * @return array<int, list<string>> Only hubs that lack something, with 'imprint' and 'privacy'
     */
    public function missing(array $hubUserIds): array
    {
        if ($hubUserIds === []) {
            return [];
        }

        $withImprint = Link::withDisabled()
            ->whereIn('user_id', $hubUserIds)
            ->where('type', 'imprint')
            ->where('is_disabled', false)
            ->distinct()
            ->pluck('user_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        $withPrivacy = UserData::usersWithArray($hubUserIds, 'legal_privacy_layer_model');

        $missing = [];
        foreach ($hubUserIds as $id) {
            $documents = array_keys(array_filter([
                'imprint' => !in_array($id, $withImprint, true),
                'privacy' => !in_array($id, $withPrivacy, true),
            ]));
            if ($documents !== []) {
                $missing[$id] = $documents;
            }
        }

        return $missing;
    }
}
