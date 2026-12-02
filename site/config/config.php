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
    'panel' => [
        'menu' => [
            'site' => [
                // Highlight the Site entry only on the site view itself,
                // not while editing pages (blog views highlight "Blog posts")
                'current' => fn (string|null $current): bool =>
                    $current === 'site' &&
                    in_array(kirby()->path(), ['', 'site'], true),
            ],
            // Links to the blog page's Panel view once it exists.
            // Required pages like the blog channel are created by admins
            // once after setup (see the role map in
            // site/blueprints/pages/blog.yml) — not through this menu.
            'blog' => [
                'icon'  => 'book',
                'label' => 'Blog posts',
                'link'  => 'pages/blog',
                'current' => fn (string|null $current): bool =>
                    str_contains(kirby()->path(), 'pages/blog'),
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
