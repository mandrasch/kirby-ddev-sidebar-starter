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

$appUrl = env('APP_URL') ?: null;
$debug = filter_var(env('KIRBY_DEBUG', false), FILTER_VALIDATE_BOOLEAN);

// Environment switch: `production` on the server, `local` in development.
// Kirby's own convention would be host-suffixed config files
// (config.example.com.php) or a config/env.php; this project standardizes
// on .env instead, so a single variable carries the environment.
// Defaults to `production` — a server that forgets to set the variable
// gets caching, the safe direction.
$environment = env('KIRBY_ENVIRONMENT', 'production');
$isProduction = $environment === 'production';

// SEO defaults. The canonical base is only set when APP_URL is configured,
// so a missing environment variable never produces an empty canonical URL.
$seoOptions = [
    'locale' => 'en_US',
];

if ($appUrl !== null) {
    $seoOptions['canonical'] = ['base' => $appUrl];
}

return [
    'debug' => $debug,
    'url' => $appUrl,
    // Full-page cache in production. Kirby flushes it automatically
    // when content changes in the Panel. Once Staticache ships Kirby 6
    // support (see README TODO), it replaces this file-based cache.
    'cache' => [
        'pages' => [
            'active' => $isProduction,
        ],
    ],
    // SEO plugin (tobimori/kirby-seo). Canonical, locale and the generated
    // metadata are configured here; the Panel tab is added per blueprint.
    'tobimori.seo' => $seoOptions,
    'panel' => [
        'menu' => [
            'site' => [
                // Highlight the Site entry on the site view's Overview tab
                // (the default), not while editing pages and not when the
                // Pages tab is open (that highlights "Pages"). Note that
                // kirby()->path() is the full request path and includes the
                // panel slug, e.g. "panel/site" or "panel/pages/blog".
                'current' => fn (string|null $current): bool =>
                    $current === 'site' &&
                    in_array(kirby()->path(), ['panel', 'panel/site'], true) &&
                    kirby()->request()->get('tab') !== 'pages',
            ],
            // The full-width pages list on the second tab of the site view.
            'pages' => [
                'icon'  => 'page',
                'label' => 'Pages',
                'link'  => 'site?tab=pages',
                'current' => fn (string|null $current): bool =>
                    in_array(kirby()->path(), ['panel', 'panel/site'], true) &&
                    kirby()->request()->get('tab') === 'pages',
            ],
            // Links to the blog page's Panel view once it exists.
            // Required pages like the blog channel are seeded once via
            // the README commands — not through this menu.
            'blog' => [
                'icon'  => 'book',
                'label' => 'Blog posts',
                'link'  => 'pages/blog',
                'current' => fn (string|null $current): bool =>
                    preg_match('#^panel/pages/blog(/|\+|$)#', kirby()->path()) === 1,
                'menu' => fn (...$args): bool =>
                    kirby()->page('blog') !== null,
            ],
            '-',
            // Plugin areas. Access is denied per role in
            // site/blueprints/users/editor.yml; entries whose plugin is
            // not installed are skipped automatically.
            'retour',
            'backups',
            'seo',
            '-',
            'users',
            'system',
        ],
    ],
];
