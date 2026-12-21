<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Domain\Shared\Support\CrawlPolicy;
use Illuminate\Console\Command;

/**
 * Closes the public area to search engines, where a server that has never run either command
 * already sits. For before launch only: see {@see CrawlPolicy}. It doesn't ask, because a later
 * `crawl:allow` undoes it at no cost.
 */
class CrawlBlock extends Command
{
	protected $signature = 'crawl:block';

	protected $description = 'Keep search engines off the public area (before launch only)';

	public function handle(CrawlPolicy $crawl): int
	{
		if ($crawl->blocked()) {
			$this->components->info('Search engines are already blocked from the public area.');

			return self::SUCCESS;
		}

		$crawl->block();

		$this->components->info('Search engines are now blocked from the public area.');

		return self::SUCCESS;
	}
}
