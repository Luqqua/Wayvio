<?php

namespace App\Console\Commands\Mod;

use App\Models\User;
use App\Services\AccountDeletionService;
use App\Services\Exceptions\AccountDeletionBlockedException;
use Illuminate\Console\Command;

class UserDeleteCommand extends BaseModCommand
{
    protected $signature = 'user:delete {id}';
    protected $description = 'Delete a user.';

    public function handle(): int
    {
        if (!$this->guardAllowed()) {
            return Command::FAILURE;
        }

        $id = $this->argument('id');
        $user = User::find($id);
        if (!$user) {
            $this->error('User not found.');
            return Command::FAILURE;
        }

        $deletionService = app(AccountDeletionService::class);

        try {
            $deletionService->deleteUser($user, [
                'source' => 'mod_console',
                'deletion_reason' => 'admin',
            ]);
        } catch (AccountDeletionBlockedException $e) {
            $this->error('The user was not deleted: the Stripe subscription could not be cancelled safely.');
            return Command::FAILURE;
        } catch (\Throwable $e) {
            report($e);
            $this->error('The user could not be deleted.');
            return Command::FAILURE;
        }

        $this->info("User #{$id} deleted.");
        return Command::SUCCESS;
    }
}
