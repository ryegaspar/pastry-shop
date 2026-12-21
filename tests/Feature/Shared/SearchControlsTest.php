<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

use function Pest\Laravel\get;

/*
 * Search engines: the admin is never indexed, public pages are unindexed until they opt in, and the
 * whole public area is refused while the crawl policy is blocked (before launch).
 *
 * The crawl flag file is pointed at a temp directory of this test's own: storage/ is shared by every
 * parallel test worker, so a file written there could leak into another worker's tests.
 */

beforeEach(function (): void {
	$this->crawlDirectory = sys_get_temp_dir() . '/crawl-' . bin2hex(random_bytes(6));
	File::ensureDirectoryExists($this->crawlDirectory);
	config()->set('crawl.file', $this->crawlDirectory . '/crawl-allowed');
});

afterEach(function (): void {
	File::deleteDirectory($this->crawlDirectory);
});

function allowCrawling(): void
{
	config()->set('crawl.enabled', true);
	File::put(config('crawl.file'), now()->toIso8601String());
}

test('every admin response carries the noindex header', function (): void {
	get(route('admin.login'))
		->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('while crawling is blocked, even an opted-in public page carries noindex', function (): void {
	get(route('public.home'))
		->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('once crawling is allowed, an opted-in public page is indexable', function (): void {
	allowCrawling();

	get(route('public.home'))
		->assertHeaderMissing('X-Robots-Tag');
});

test('once crawling is allowed, a public page that did not opt in stays unindexed', function (): void {
	allowCrawling();

	get(route('public.login'))
		->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('the flag file alone does not open a server without CRAWL_ENABLED', function (): void {
	File::put(config('crawl.file'), now()->toIso8601String());

	get(route('public.home'))
		->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('robots.txt refuses everything on the admin host, always', function (): void {
	allowCrawling();

	get('http://' . adminUrl() . '/robots.txt')
		->assertOk()
		->assertSeeText('Disallow: /');
});

test('robots.txt refuses the public host while blocked and opens it once allowed', function (): void {
	get('http://' . baseUrl() . '/robots.txt')->assertSeeText('Disallow: /');

	allowCrawling();

	$body = get('http://' . baseUrl() . '/robots.txt')->getContent();

	expect($body)->toContain('Disallow:')
		->not->toContain('Disallow: /');
});

test('crawl:allow and crawl:block flip the switch', function (): void {
	config()->set('crawl.enabled', true);

	$this->artisan('crawl:allow', ['--force' => true])->assertSuccessful();
	expect(File::exists(config('crawl.file')))->toBeTrue();

	$this->artisan('crawl:block')->assertSuccessful();
	expect(File::exists(config('crawl.file')))->toBeFalse();
});

test('crawl:allow refuses on a server without CRAWL_ENABLED', function (): void {
	$this->artisan('crawl:allow', ['--force' => true])->assertFailed();

	expect(File::exists(config('crawl.file')))->toBeFalse();
});
