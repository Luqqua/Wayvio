<?php

namespace App\Console\Commands\Mod;

use App\Models\PageReport;
use Illuminate\Console\Command;

class ReportUserCommand extends BaseModCommand
{
    protected $signature = 'report:user {user_id} {--with-deleted}';
    protected $description = 'Check whether the page of a user was reported.';

    public function handle(): int
    {
        if (!$this->guardAllowed()) {
            return Command::FAILURE;
        }

        $userId = (int) $this->argument('user_id');
        if ($userId <= 0) {
            $this->error('user_id must be greater than 0.');
            return Command::FAILURE;
        }

        $query = $this->option('with-deleted')
            ? PageReport::withTrashed()
            : PageReport::query();

        $report = $query->where('reported_user_id', $userId)->first();
        if (!$report) {
            $this->info("There is no report for user #{$userId}.");
            return Command::SUCCESS;
        }

        $this->line('Report found.');
        $this->line('ID: ' . $report->id);
        $this->line('User: #' . $report->reported_user_id);
        $this->line('Page: ' . $report->reported_page_name_snapshot);
        $this->line('URL Snapshot: ' . $report->reported_page_url_snapshot);
        $this->line('Report count: ' . $report->report_count);
        $this->line('Status: ' . $report->status);
        $this->line('Last reason: ' . ($report->last_report_type ?? '-'));
        $this->line('Message: ' . ($report->last_report_message ?? '-'));
        $this->line('First reported: ' . (optional($report->first_reported_at)->toDateTimeString() ?? '-'));
        $this->line('Last reported: ' . (optional($report->last_reported_at)->toDateTimeString() ?? '-'));
        $this->line('Moderator comment: ' . ($report->moderator_comment ?? '-'));
        $this->line('Deleted: ' . $this->boolLabel($report->trashed()));

        return Command::SUCCESS;
    }
}
