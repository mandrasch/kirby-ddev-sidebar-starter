<?php

use Dotenv\Dotenv;

// Load .env values before Kirby parses the configuration.
// Based on the Kirby Baukasten setup:
// https://github.com/tobimori/kirby-baukasten/blob/main/site/config/config.php
Dotenv::createImmutable(
    dirname(__DIR__, 2),
    ['.env', '.env.local'],
    false
)->safeLoad();

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);

        return $value !== false
            ? $value
            : $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
}

$viteDev = file_exists(__DIR__ . '/../../.dev');
$appUrl = env('APP_URL') ?: null;
$debug = filter_var(env('KIRBY_DEBUG', false), FILTER_VALIDATE_BOOLEAN);
$kirbyCache = filter_var(env('KIRBY_CACHE', true), FILTER_VALIDATE_BOOLEAN);

return [
    'debug' => $debug,
    'url' => $appUrl,
    'hooks' => [
        // Allow the first blog page, but block any additional one
        'page.create:before' => function ($page, array $input) {
            if ($page->intendedTemplate()->name() !== 'blog') {
                return;
            }

            $existing = $page->site()
                ->index(true)
                ->filter(
                    fn ($existingPage) =>
                        $existingPage->is($page) === false &&
                        $existingPage->intendedTemplate()->name() === 'blog'
                );

            if ($existing->isNotEmpty() === true) {
                throw new \Kirby\Exception\Exception(
                    message: 'Only one blog page is allowed.'
                );
            }
        },
    ],
    'panel' => [
        'menu' => [
            'site' => [
                // Restore the original site dashboard button
                'current' => fn (string|null $current): bool =>
                    $current === 'site' &&
                    in_array(kirby()->path(), ['', 'site'], true),
            ],
            'pages',
            'blog' => [
                'icon'  => 'book',
                'label' => 'Blog',
                'link'  => 'pages/blog',
                'current' => fn (string|null $current): bool =>
                    str_contains(kirby()->path(), 'pages/blog'),
                // Hide the entry until the blog page exists
                'menu' => fn (...$args): bool =>
                    kirby()->page('blog') !== null,
            ],
            '-',
            'users',
            'system',
        ],
    ],
    'cache' => [
        'pages' => [
            'active' => $kirbyCache && $viteDev === false,
            'type'   => 'static',
        ],
    ],
];
