<?php

namespace App\Console\Commands\Mod;

use App\Models\User;
use Illuminate\Console\Command;

class UserUpdateStateCommand extends BaseModCommand
{
    protected $signature = 'user:update-state {user_id} {--status= : yes|no|blocked|active} {--verification= : verified|unverified|pending}';
    protected $description = 'Set the status (block) and/or verification of a user.';

    public function handle(): int
    {
        if (!$this->guardAllowed()) {
            return Command::FAILURE;
        }

        $user = User::find($this->argument('user_id'));
        if (!$user) {
            $this->error('User not found.');
            return Command::FAILURE;
        }

        $statusInput = $this->option('status');
        $verificationInput = $this->option('verification');

        if ($statusInput === null && $verificationInput === null) {
            $this->error('Set at least one option: --status or --verification.');
            return Command::FAILURE;
        }

        $status = $this->normalizeStatus($statusInput);
        if ($statusInput !== null && $status === null) {
            $this->error('Invalid status. Allowed: yes|no (or blocked|active).');
            return Command::FAILURE;
        }

        $verification = $this->normalizeVerification($verificationInput);
        if ($verificationInput !== null && $verification === null) {
            $this->error('Invalid verification. Allowed: verified|unverified|pending.');
            return Command::FAILURE;
        }

        if ($status !== null) {
            $user->block = $status;
        }

        if ($verification !== null) {
            $user->email_verified_at = $verification ? now() : null;
        }

        if (!$user->isDirty()) {
            $this->info('No change needed.');
            return Command::SUCCESS;
        }

        $user->save();

        $this->line('User #' . $user->id . ' updated.');
        $this->line('Status (block): ' . $user->block);
        $this->line('Verification: ' . ($user->email_verified_at ? 'verified' : 'unverified'));

        return Command::SUCCESS;
    }

    private function normalizeStatus(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = strtolower(trim($value));
        return match ($value) {
            'yes', 'blocked', 'block', 'pending' => 'yes',
            'no', 'active', 'approved', 'unblocked' => 'no',
            default => null,
        };
    }

    private function normalizeVerification(?string $value): ?bool
    {
        if ($value === null) {
            return null;
        }

        $value = strtolower(trim($value));
        return match ($value) {
            'verified', 'verify', 'yes', 'true', '1' => true,
            'unverified', 'pending', 'no', 'false', '0' => false,
            default => null,
        };
    }
}
