<?php

namespace App\Services\InternalAdmin;

use InvalidArgumentException;

class InternalAdminActionRegistry
{
    /**
     * Only what admin-management offers: the buttons in Admin Ops, the registration gate and the backup page.
     *
     * @return array<string,array<string,mixed>>
     */
    public function all(): array
    {
        return [
            'user_view' => [
                'command' => 'user:view',
                'params' => [
                    'id' => ['artisan' => 'id', 'type' => 'int', 'required' => true, 'min' => 1],
                ],
            ],
            'user_links' => [
                'command' => 'user:links',
                'params' => [
                    'id' => ['artisan' => 'id', 'type' => 'int', 'required' => true, 'min' => 1],
                ],
            ],
            'user_update_state' => [
                'command' => 'user:update-state',
                'params' => [
                    'user_id' => ['artisan' => 'user_id', 'type' => 'int', 'required' => true, 'min' => 1],
                    'status' => ['artisan' => '--status', 'type' => 'string', 'enum' => ['yes', 'no', 'blocked', 'active']],
                    'verification' => ['artisan' => '--verification', 'type' => 'string', 'enum' => ['verified', 'unverified', 'pending']],
                ],
            ],
            'user_delete' => [
                'command' => 'user:delete',
                'params' => [
                    'id' => ['artisan' => 'id', 'type' => 'int', 'required' => true, 'min' => 1],
                ],
            ],
            'twofactor_disable' => [
                'command' => 'twofactor:disable',
                'params' => [
                    'user_id' => ['artisan' => 'user_id', 'type' => 'int', 'required' => true, 'min' => 1],
                    'force' => ['artisan' => '--force', 'type' => 'bool', 'default' => true],
                ],
            ],
            'registration_set' => [
                'command' => 'registration:set',
                'params' => [
                    'state' => ['artisan' => 'state', 'type' => 'string', 'required' => true, 'enum' => ['enable', 'disable']],
                ],
            ],
            'tier_set' => [
                'command' => 'tier:set',
                'params' => [
                    'user_id' => ['artisan' => 'user_id', 'type' => 'int', 'required' => true, 'min' => 1],
                    'tier' => ['artisan' => 'tier', 'type' => 'string', 'required' => true, 'max' => 64, 'enum' => ['free', 'basic', 'pro', 'agency']],
                    'expires' => ['artisan' => '--expires', 'type' => 'string', 'max' => 32],
                    'months' => ['artisan' => '--months', 'type' => 'int', 'min' => 1],
                    'hubs' => ['artisan' => '--hubs', 'type' => 'int', 'min' => 1],
                    'delete' => ['artisan' => '--delete', 'type' => 'string', 'max' => 512],
                    'strategy' => ['artisan' => '--strategy', 'type' => 'string', 'enum' => ['least_links', 'newest', 'oldest']],
                    'dry_run' => ['artisan' => '--dry-run', 'type' => 'bool', 'default' => false],
                ],
            ],
            'analytics_view' => [
                'command' => 'analytics:view',
                'params' => [
                    'user_id' => ['artisan' => 'user_id', 'type' => 'int', 'required' => true, 'min' => 1],
                ],
            ],
            'report_user' => [
                'command' => 'report:user',
                'params' => [
                    'user_id' => ['artisan' => 'user_id', 'type' => 'int', 'required' => true, 'min' => 1],
                    'with_deleted' => ['artisan' => '--with-deleted', 'type' => 'bool', 'default' => false],
                ],
            ],
            'report_delete' => [
                'command' => 'report:delete',
                'params' => [
                    'report_id' => ['artisan' => 'report_id', 'type' => 'int', 'required' => true, 'min' => 1],
                    'force' => ['artisan' => '--force', 'type' => 'bool', 'default' => false],
                ],
            ],
            'report_processed' => [
                'command' => 'report:processed',
                'params' => [
                    'report_id' => ['artisan' => 'report_id', 'type' => 'int', 'required' => true, 'min' => 1],
                    'undo' => ['artisan' => '--undo', 'type' => 'bool', 'default' => false],
                    'by_user' => ['artisan' => '--by-user', 'type' => 'int', 'min' => 1],
                ],
            ],
            'report_comment' => [
                'command' => 'report:comment',
                'params' => [
                    'report_id' => ['artisan' => 'report_id', 'type' => 'int', 'required' => true, 'min' => 1],
                    'comment' => ['artisan' => 'comment', 'type' => 'string', 'max' => 40],
                    'clear' => ['artisan' => '--clear', 'type' => 'bool', 'default' => false],
                ],
            ],
            'backup_list' => [
                'command' => 'backup:list',
                'params' => [
                    'disk' => ['artisan' => '--disk', 'type' => 'string', 'max' => 64],
                ],
            ],
            'backup_status' => [
                'command' => 'backup:status',
                'params' => [
                    'json' => ['artisan' => '--json', 'type' => 'bool', 'default' => true],
                ],
            ],
            'backup_configure' => [
                'command' => 'backup:configure',
                'params' => [
                    'target_profile' => ['artisan' => '--target-profile', 'type' => 'string', 'enum' => ['local', 's3']],
                    'apply_profile_defaults' => ['artisan' => '--apply-profile-defaults', 'type' => 'bool', 'default' => false],
                    'db_auto' => ['artisan' => '--db-auto', 'type' => 'string', 'enum' => ['true', 'false']],
                    'db_interval' => ['artisan' => '--db-interval', 'type' => 'string', 'enum' => ['daily', 'weekly', 'monthly']],
                    'db_time' => ['artisan' => '--db-time', 'type' => 'string', 'max' => 5],
                    'db_disk' => ['artisan' => '--db-disk', 'type' => 'string', 'max' => 64],
                    'db_connection' => ['artisan' => '--db-connection', 'type' => 'string', 'max' => 32],
                    'media_auto' => ['artisan' => '--media-auto', 'type' => 'string', 'enum' => ['true', 'false']],
                    'media_interval' => ['artisan' => '--media-interval', 'type' => 'string', 'enum' => ['daily', 'weekly', 'monthly']],
                    'media_time' => ['artisan' => '--media-time', 'type' => 'string', 'max' => 5],
                    'media_target_disk' => ['artisan' => '--media-target-disk', 'type' => 'string', 'max' => 64],
                    'media_prefix' => ['artisan' => '--media-prefix', 'type' => 'string', 'max' => 255],
                    'media_health_max_age_hours' => ['artisan' => '--media-health-max-age-hours', 'type' => 'int', 'min' => 1],
                    'media_restore_drill' => ['artisan' => '--media-restore-drill', 'type' => 'string', 'enum' => ['true', 'false']],
                    'media_restore_drill_day' => ['artisan' => '--media-restore-drill-day', 'type' => 'int', 'min' => 1],
                    'media_restore_drill_time' => ['artisan' => '--media-restore-drill-time', 'type' => 'string', 'max' => 5],
                    'media_restore_drill_sample' => ['artisan' => '--media-restore-drill-sample', 'type' => 'int', 'min' => 1],
                    'full_auto' => ['artisan' => '--full-auto', 'type' => 'string', 'enum' => ['true', 'false']],
                    'full_interval' => ['artisan' => '--full-interval', 'type' => 'string', 'enum' => ['daily', 'weekly', 'monthly']],
                    'full_time' => ['artisan' => '--full-time', 'type' => 'string', 'max' => 5],
                    'full_db_disk' => ['artisan' => '--full-db-disk', 'type' => 'string', 'max' => 64],
                    'full_media_target_disk' => ['artisan' => '--full-media-target-disk', 'type' => 'string', 'max' => 64],
                    'full_media_prefix' => ['artisan' => '--full-media-prefix', 'type' => 'string', 'max' => 255],
                    'full_manifest_disk' => ['artisan' => '--full-manifest-disk', 'type' => 'string', 'max' => 64],
                    'full_prefix' => ['artisan' => '--full-prefix', 'type' => 'string', 'max' => 255],
                    'alert_webhook_url' => ['artisan' => '--alert-webhook-url', 'type' => 'string', 'max' => 512],
                    'json' => ['artisan' => '--json', 'type' => 'bool', 'default' => true],
                ],
            ],
            'backup_create' => [
                'command' => 'backup:create',
                'params' => [
                    'disk' => ['artisan' => '--disk', 'type' => 'string', 'max' => 64],
                    'path' => ['artisan' => '--path', 'type' => 'string', 'max' => 255],
                ],
            ],
            'backup_run_full' => [
                'command' => 'backup:run-full',
                'params' => [
                    'snapshot' => ['artisan' => '--snapshot', 'type' => 'string', 'max' => 64],
                    'db_disk' => ['artisan' => '--db-disk', 'type' => 'string', 'max' => 64],
                    'media_target_disk' => ['artisan' => '--media-target-disk', 'type' => 'string', 'max' => 64],
                    'media_prefix' => ['artisan' => '--media-prefix', 'type' => 'string', 'max' => 255],
                    'manifest_disk' => ['artisan' => '--manifest-disk', 'type' => 'string', 'max' => 64],
                    'manifest_prefix' => ['artisan' => '--manifest-prefix', 'type' => 'string', 'max' => 255],
                ],
            ],
            'media_backup_run' => [
                'command' => 'media:backup',
                'params' => [
                    'source_disk' => ['artisan' => '--source-disk', 'type' => 'string', 'max' => 64],
                    'target_disk' => ['artisan' => '--target-disk', 'type' => 'string', 'max' => 64],
                    'prefix' => ['artisan' => '--prefix', 'type' => 'string', 'max' => 255],
                    'snapshot' => ['artisan' => '--snapshot', 'type' => 'string', 'max' => 64],
                ],
            ],
            'media_backup_health' => [
                'command' => 'media:backup-health',
                'params' => [
                    'disk' => ['artisan' => '--disk', 'type' => 'string', 'max' => 64],
                    'prefix' => ['artisan' => '--prefix', 'type' => 'string', 'max' => 255],
                    'snapshot' => ['artisan' => '--snapshot', 'type' => 'string', 'max' => 64],
                    'max_age_hours' => ['artisan' => '--max-age-hours', 'type' => 'int', 'min' => 1],
                    'allow_failed_files' => ['artisan' => '--allow-failed-files', 'type' => 'bool', 'default' => false],
                ],
            ],
        ];
    }

    /**
     * @return array<string,mixed>|null
     */
    public function find(string $actionKey): ?array
    {
        $all = $this->all();

        return $all[$actionKey] ?? null;
    }

    /**
     * @param array<string,mixed> $definition
     * @param array<string,mixed> $params
     *
     * @return array<string,mixed>
     */
    public function buildArtisanInput(array $definition, array $params): array
    {
        $input = [];
        $paramDefs = $definition['params'] ?? [];

        foreach ($paramDefs as $paramName => $paramDef) {
            $hasProvidedValue = array_key_exists($paramName, $params);
            $rawValue = $hasProvidedValue ? $params[$paramName] : null;

            if (!$hasProvidedValue && array_key_exists('default', $paramDef)) {
                $rawValue = $paramDef['default'];
                $hasProvidedValue = true;
            }

            $coerced = $this->coerceValue($paramName, $paramDef, $rawValue, $hasProvidedValue);

            if ($coerced === null) {
                continue;
            }

            $artisanKey = (string) ($paramDef['artisan'] ?? $paramName);
            $input[$artisanKey] = $coerced;
        }

        return $input;
    }

    /**
     * @param array<string,mixed> $paramDef
     */
    private function coerceValue(string $paramName, array $paramDef, mixed $rawValue, bool $hasProvidedValue): mixed
    {
        $required = (bool) ($paramDef['required'] ?? false);
        $type = (string) ($paramDef['type'] ?? 'string');

        if (!$hasProvidedValue) {
            if ($required) {
                throw new InvalidArgumentException("Missing required parameter '{$paramName}'");
            }

            return null;
        }

        if ($type === 'bool') {
            $boolValue = $this->toBool($rawValue);
            if (!$boolValue && !($paramDef['send_false'] ?? false)) {
                return null;
            }
            return $boolValue;
        }

        if ($rawValue === null) {
            if ($required) {
                throw new InvalidArgumentException("Missing required parameter '{$paramName}'");
            }
            return null;
        }

        if ($type === 'int') {
            if (is_int($rawValue)) {
                $value = $rawValue;
            } elseif (is_string($rawValue) && preg_match('/^-?\d+$/', trim($rawValue)) === 1) {
                $value = (int) trim($rawValue);
            } elseif (is_numeric($rawValue)) {
                $value = (int) $rawValue;
            } else {
                throw new InvalidArgumentException("Parameter '{$paramName}' must be an integer");
            }

            $min = $paramDef['min'] ?? null;
            if (is_int($min) && $value < $min) {
                throw new InvalidArgumentException("Parameter '{$paramName}' must be >= {$min}");
            }

            return $value;
        }

        $value = trim((string) $rawValue);
        if ($value === '') {
            if ($required) {
                throw new InvalidArgumentException("Parameter '{$paramName}' must not be empty");
            }
            return null;
        }

        $max = $paramDef['max'] ?? null;
        if (is_int($max) && mb_strlen($value) > $max) {
            throw new InvalidArgumentException("Parameter '{$paramName}' exceeds max length {$max}");
        }

        $enum = $paramDef['enum'] ?? null;
        if (is_array($enum) && !in_array($value, $enum, true)) {
            throw new InvalidArgumentException("Parameter '{$paramName}' must be one of: " . implode(', ', $enum));
        }

        return $value;
    }

    private function toBool(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            return (int) $value === 1;
        }

        $normalized = strtolower(trim((string) $value));
        return in_array($normalized, ['1', 'true', 'yes', 'on'], true);
    }
}
