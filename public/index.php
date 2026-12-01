<?php

use Kirby\Cms\App as Kirby;

// Kirby Staticache: serve statically cached pages before Kirby boots.
// Cache files live in data/runtime/cache/<host>/pages.
(function () {
	$root = __DIR__ . '/../data/runtime/cache';

	// only execute Staticache for web requests
	if (php_sapi_name() === 'cli') {
		return;
	}

	// skip the static cache while the Vite dev server is running
	if (is_file(__DIR__ . '/../.dev')) {
		return;
	}

	// only use cached files for static responses, pass dynamic requests through
	if (in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD']) === false) {
		return;
	}

	// check if a cache for this domain exists
	$root .= '/' . $_SERVER['SERVER_NAME'] . '/pages';

	if (is_dir($root) !== true) {
		return;
	}

	// determine the exact file to use
	$path = $root . '/' . ltrim($_SERVER['REQUEST_URI'] ?? '', '/');

	if (is_file($path . '/index.html') === true) {
		$path = $path . '/index.html';
	} elseif (is_file($path) !== true) {
		return;
	}

	// try to determine the content type from the static file
	if ($mime = @mime_content_type($path)) {
		header("Content-Type: $mime");
	}

	die(file_get_contents($path));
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
