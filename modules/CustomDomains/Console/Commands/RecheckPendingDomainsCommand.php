<?php

namespace Modules\CustomDomains\Console\Commands;

use Illuminate\Console\Command;
use Modules\CustomDomains\Services\DomainSSLService;

class RecheckPendingDomainsCommand extends Command
{
    protected $signature = 'domains:recheck-pending';

    protected $description = 'Check domains again that wait for Cloudflare, at growing intervals and for one day at most.';

    public function handle(DomainSSLService $domainSslService): int
    {
        $this->info('Checked ' . $domainSslService->recheckPendingDomains() . ' waiting domain(s).');

        return self::SUCCESS;
    }
}
