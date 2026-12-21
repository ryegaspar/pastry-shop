<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Domain\Shared\Support\CrawlPolicy;
use Illuminate\Console\Command;

/**
 * Reports whether search engines may crawl the public area. Worth running after a deploy: a
 * blocked site looks the same as an open one to everyone but a crawler.
 */
class CrawlStatus extends Command
{
	protected $signature = 'crawl:status';

	protected $description = 'Report whether search engines may crawl the public area';

	public function handle(CrawlPolicy $crawl): int
	{
		if ($crawl->allowed()) {
			$this->components->info('Allowed. Search engines may crawl and index the public area.');
			$this->line("Opened at {$crawl->allowedAt()}.");

			return self::SUCCESS;
		}

		if (! $crawl->isEnabledOnThisServer()) {
			$this->components->warn('Blocked on this server. CRAWL_ENABLED is off.');

			return self::SUCCESS;
		}

		$this->components->warn('Blocked. Search engines are refused the public area.');
		$this->line('Run crawl:allow to open it.');

		return self::SUCCESS;
	}
}
