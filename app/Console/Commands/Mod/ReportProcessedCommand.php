<?php

namespace App\Console\Commands\Mod;

use App\Models\PageReport;
use App\Models\User;
use Illuminate\Console\Command;

class ReportProcessedCommand extends BaseModCommand
{
    protected $signature = 'report:processed {report_id} {--undo} {--by-user=}';
    protected $description = 'Mark a report as processed or reopen it.';

    public function handle(): int
    {
        if (!$this->guardAllowed()) {
            return Command::FAILURE;
        }

        $report = PageReport::withTrashed()->find((int) $this->argument('report_id'));
        if (!$report) {
            $this->error('Report not found.');
            return Command::FAILURE;
        }
        if ($report->trashed()) {
            $this->error('The report is deleted. Restore it first.');
            return Command::FAILURE;
        }

        $processedBy = null;
        $byUserOption = $this->option('by-user');
        if ($byUserOption !== null && $byUserOption !== '') {
            if (!ctype_digit((string) $byUserOption)) {
                $this->error('--by-user must be a number.');
                return Command::FAILURE;
            }
            $processedBy = User::find((int) $byUserOption);
            if (!$processedBy) {
                $this->error('User for --by-user not found.');
                return Command::FAILURE;
            }
        }

        if ($this->option('undo')) {
            $report->status = PageReport::STATUS_OPEN;
            $report->processed_at = null;
            $report->processed_by_user_id = null;
            $report->save();
            $this->info("Report #{$report->id} is open again.");
            return Command::SUCCESS;
        }

        $report->status = PageReport::STATUS_PROCESSED;
        $report->processed_at = now();
        $report->processed_by_user_id = $processedBy?->id;
        $report->save();

        $this->info("Report #{$report->id} marked as processed.");
        return Command::SUCCESS;
    }
}
