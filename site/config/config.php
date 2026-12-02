<?php

use Dotenv\Dotenv;

// Load .env values before Kirby parses the configuration.
// Copy .env.local.example (DDEV) or .env.production.example (server)
// to .env; an optional .env.local overrides values from .env.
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

// Site URL. Inside a DDEV container IS_DDEV_PROJECT is always set and
// DDEV_PRIMARY_URL carries the URL of this checkout's own project —
// `name:` is omitted from .ddev/config.yaml, so each checkout's project
// name is its folder name and no .env edit is needed per checkout.
// Outside DDEV (production deploys) APP_URL from .env is used instead.
$isDdev = env('IS_DDEV_PROJECT') === 'true';
$appUrl = $isDdev
    ? (env('DDEV_PRIMARY_URL') ?: null)
    : (env('APP_URL') ?: null);
$debug = filter_var(env('KIRBY_DEBUG', false), FILTER_VALIDATE_BOOLEAN);

// Environment switch: `production` on the server, `local` in development.
// Kirby's own convention would be host-suffixed config files
// (config.example.com.php) or a config/env.php; this project standardizes
// on .env instead, so a single variable carries the environment.
// Defaults to `production` — a server that forgets to set the variable
// gets caching, the safe direction.
$environment = env('KIRBY_ENVIRONMENT', 'production');
$isProduction = $environment === 'production';

// SEO defaults. The canonical base is only set when a site URL is
// configured (DDEV_PRIMARY_URL in DDEV, APP_URL elsewhere), so a missing
// environment variable never produces an empty canonical URL.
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
            // The site view is the dashboard. Its label comes from the
            // blueprint title in site/blueprints/site.yml ("Dashboard"),
            // its default tab is the pages overview. Highlight it only on
            // the site view itself — page views highlight their own
            // entries (e.g. "Blog posts").
            'site' => [
                'label' => 'Dashboard',
                'current' => fn (string|null $current): bool =>
                    $current === 'site' &&
                    in_array(kirby()->path(), ['panel', 'panel/site'], true),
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
