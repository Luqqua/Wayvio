<?php

namespace App\Console\Commands\Mod;

use App\Models\User;
use Illuminate\Console\ConfirmableTrait;
use App\Notifications\TwoFactorDisabledByAdminNotification;
use Illuminate\Support\Str;

class TwoFactorDisableCommand extends BaseModCommand
{
    use ConfirmableTrait;

    protected $signature = 'twofactor:disable {user_id : ID of the user} {--force : Run without asking}';

    protected $description = 'Disable 2FA of a user and delete the secret and recovery codes (admins and moderators only).';

    public function handle(): int
    {
        if (!$this->guardAllowed()) {
            return self::FAILURE;
        }

        $userId = $this->argument('user_id');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User {$userId} not found.");
            return self::FAILURE;
        }

        if (!$this->option('force') && !$this->confirm("Disable 2FA and delete the codes of {$user->id} ({$user->email})?")) {
            $this->info('Cancelled.');
            return self::SUCCESS;
        }

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_enabled' => false,
            'two_factor_confirmed_at' => null,
        ])->save();

        // Session flags are session-bound; ensure fresh login by clearing remember token.
        $user->setRememberToken(Str::random(60));
        $user->save();

        try {
            $user->notify(new TwoFactorDisabledByAdminNotification());
        } catch (\Throwable $e) {
            $this->warn('The email notification could not be sent.');
        }

        $this->info("2FA of user {$user->id} is disabled, all secrets and codes are deleted.");
        return self::SUCCESS;
    }
}
