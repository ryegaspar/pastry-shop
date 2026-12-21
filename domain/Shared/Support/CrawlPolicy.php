<?php

declare(strict_types=1);

namespace Domain\Shared\Support;

use Illuminate\Support\Facades\File;

/**
 * Whether search engines may crawl and index the public area. Set by `crawl:allow` and
 * `crawl:block`, reported by `crawl:status`. The admin host never consults it: it is always
 * refused.
 *
 * Crawling needs both switches in config/crawl.php: `crawl.enabled` on this server, and the flag
 * file `crawl:allow` writes. A fresh install starts blocked.
 *
 * Blocked serves `Disallow: /` and a noindex header together. That is only right before launch,
 * while nothing is indexed: once pages are in an index, a crawler refused by robots.txt never
 * fetches them, so it never reads the noindex that would remove them. `crawl:block` is therefore
 * not a way to pull a live site out of search results.
 */
final class CrawlPolicy
{
	public function allowed(): bool
	{
		return $this->isEnabledOnThisServer() && File::exists($this->flagFile());
	}

	public function blocked(): bool
	{
		return ! $this->allowed();
	}

	public function allow(): void
	{
		File::put($this->flagFile(), now()->toIso8601String());
	}

	public function block(): void
	{
		File::delete($this->flagFile());
	}

	/**
	 * When crawling was allowed, as ISO 8601. Null while blocked, including on a server where
	 * crawling is disabled.
	 */
	public function allowedAt(): ?string
	{
		return $this->allowed() ? trim(File::get($this->flagFile())) : null;
	}

	/**
	 * Whether this server may open the public area to search engines at all. Off everywhere but
	 * the live production server.
	 */
	public function isEnabledOnThisServer(): bool
	{
		return (bool)config('crawl.enabled');
	}

	private function flagFile(): string
	{
		return (string)config('crawl.file');
	}
}
