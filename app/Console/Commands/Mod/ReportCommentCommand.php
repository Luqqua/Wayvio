<?php

namespace App\Console\Commands\Mod;

use App\Models\PageReport;
use Illuminate\Console\Command;

class ReportCommentCommand extends BaseModCommand
{
    protected $signature = 'report:comment {report_id} {comment?} {--clear}';
    protected $description = 'Set the comment of a report (40 characters at most).';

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
            $this->error('The report is deleted, it cannot be commented.');
            return Command::FAILURE;
        }

        if ($this->option('clear')) {
            $report->moderator_comment = null;
            $report->save();
            $this->info("Comment of report #{$report->id} cleared.");
            return Command::SUCCESS;
        }

        $comment = trim((string) $this->argument('comment'));
        if ($comment === '') {
            $this->error('The comment is missing. Use --clear to remove one.');
            return Command::FAILURE;
        }

        if (mb_strlen($comment) > 40) {
            $this->error('The comment can have 40 characters at most.');
            return Command::FAILURE;
        }

        $report->moderator_comment = $comment;
        $report->save();

        $this->info("Comment of report #{$report->id} saved.");
        return Command::SUCCESS;
    }
}
