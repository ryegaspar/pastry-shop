<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Domain\Shared\Support\CrawlPolicy;
use Illuminate\Console\Command;
use Illuminate\Console\ConfirmableTrait;

/**
 * Opens the public area to search engines. It asks first in production, because an indexed page
 * leaves Google on Google's schedule, not ours. It refuses on a server without CRAWL_ENABLED.
 */
class CrawlAllow extends Command
{
	use ConfirmableTrait;

	protected $signature = 'crawl:allow {--force : Skip the production confirmation}';

	protected $description = 'Let search engines crawl and index the public area; the admin stays blocked';

	public function handle(CrawlPolicy $crawl): int
	{
		if (! $crawl->isEnabledOnThisServer()) {
			$this->components->error('Crawling is disabled on this server. Set CRAWL_ENABLED=true to allow it.');

			return self::FAILURE;
		}

		if (! $this->confirmToProceed()) {
			return self::FAILURE;
		}

		if ($crawl->allowed()) {
			$this->components->info('Search engines are already allowed on the public area.');

			return self::SUCCESS;
		}

		$crawl->allow();

		$this->components->info('Search engines may now crawl and index the public area.');
		$this->line('The admin host stays blocked.');

		return self::SUCCESS;
	}
}
