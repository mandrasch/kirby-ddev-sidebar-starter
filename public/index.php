<?php

use Kirby\Cms\App as Kirby;

// Serve Staticache's pre-rendered pages before Kirby boots (see "Caching").
// Only GET/HEAD requests without a query string are handled; everything
// else falls through to Kirby. Staticache stores the response headers
// before the body because `headers` is enabled in site/config/config.php.
(function (): void {
	if (PHP_SAPI === 'cli') {
		return;
	}

	if (in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true) === false) {
		return;
	}

	if (($_SERVER['QUERY_STRING'] ?? '') !== '') {
		return;
	}

	$root = realpath(dirname(__DIR__) . '/data/runtime/cache/pages');

	if ($root === false) {
		return;
	}

	$path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
	$path = $root . ($path === '' ? '' : '/' . $path);

	$file = realpath($path . '/index.html');

	if ($file === false || is_file($file) === false) {
		$file = realpath($path);
	}

	if (
		$file === false ||
		is_file($file) === false ||
		str_starts_with($file, $root . DIRECTORY_SEPARATOR) === false
	) {
		return;
	}

	$content = file_get_contents($file);

	if ($content === false) {
		return;
	}

	// Newer cache files start with the stored response headers.
	$divide = str_starts_with($content, 'Status:') ? strpos($content, "\n\n") : false;
	$headers = $divide === false ? '' : substr($content, 0, $divide);
	$body = $divide === false ? $content : substr($content, $divide + 2);

	foreach (explode("\n", $headers) as $header) {
		if ($header === '') {
			continue;
		}

		if (str_starts_with($header, 'Status:') === true) {
			http_response_code((int) trim(substr($header, 7)));
			continue;
		}

		header($header);
	}

	if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'HEAD') {
		echo $body;
	}

	exit;
})();

require dirname(__DIR__) . '/vendor/autoload.php';

$kirby = new Kirby([
	'roots' => [
		'index'     => __DIR__,
		'base'      => $base = dirname(__DIR__),
		'site'      => $base . '/site',
		'data'      => $data = $base . '/data',
		'content'   => $data . '/storage/content',
		'accounts'  => $data . '/storage/accounts',
		'languages' => $data . '/storage/languages',
		'license'   => $data . '/storage/.license',
		'cache'     => $data . '/runtime/cache',
		'logs'      => $data . '/runtime/logs',
		'sessions'  => $data . '/runtime/sessions',
	]
]);

echo $kirby->render();
