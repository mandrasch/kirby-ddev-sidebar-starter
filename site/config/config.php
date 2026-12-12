<?php

use Dotenv\Dotenv;
use tobimori\DreamForm\Support\Menu;

// Load .env values before Kirby parses the configuration.
// Copy .env.local.example (DDEV) or .env.production.example (server)
// to .env; an optional .env.local overrides single values because it is
// loaded last (the last value wins within one Dotenv load).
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

// DreamForm encrypts the values it embeds in a form with this secret.
// Only the HTMX and API submission modes need it, but a production site
// should always set it: without the option the plugin falls back to
// Kirby's `content.salt`, which this project leaves unconfigured and
// would then abort with "Secret not set". The secret is per environment
// and never committed (DREAMFORM_SECRET in .env).
$dreamformOptions = [];

if (is_string($dreamformSecret = env('DREAMFORM_SECRET')) && $dreamformSecret !== '') {
    $dreamformOptions['secret'] = $dreamformSecret;
}

return [
    'debug' => $debug,
    'url' => $appUrl,
    // Static page cache in production (getkirby/staticache). The plugin
    // writes full pages to data/runtime/cache/pages; the loader at the top
    // of public/index.php serves them before Kirby boots. Kirby flushes
    // the cache automatically when content changes in the Panel.
    // The fixed prefix keeps the cache path independent of the request
    // host (this starter serves a single domain per environment).
    // The error page stays dynamic so 404 responses keep their status.
    'cache' => [
        'pages' => [
            'active'  => $isProduction,
            'type'    => 'static',
            'prefix'  => 'pages',
            'headers' => true,
            'ignore'  => fn ($page) => $page->isErrorPage() === true,
        ],
    ],
    // Responsive image widths for the shared image snippet
    // (site/snippets/image.php). Named srcsets keep the templates terse;
    // the snippet only emits srcset for resizable raster images.
    'thumbs' => [
        'srcsets' => [
            'default'    => [400, 800, 1200, 1600],
            'hero'       => [640, 960, 1280, 1600, 2000],
            'article'    => [640, 960, 1280, 1600],
            'card'       => [320, 480, 640, 800],
            'image-text' => [480, 720, 960, 1280],
        ],
    ],
    // SEO plugin (tobimori/kirby-seo). Canonical, locale and the generated
    // metadata are configured here; the Panel tab is added per blueprint.
    'tobimori.seo' => $seoOptions,
    // Form builder (tobimori/kirby-dreamform). Forms and submissions live
    // in the plugin's own `forms` page, which it creates on the first
    // Panel visit; see the menu entry below.
    'tobimori.dreamform' => $dreamformOptions,
    // Panel navigation: core only. The site view (`/panel/site`, titled
    // "Dashboard" by site/blueprints/site.yml) is the single site entry;
    // it lists the top-level pages and the Projects pagelist, with the
    // Navigation, Settings and Metadata & SEO tabs next to it. No entry
    // is renamed and no channel entry is added.
    //
    // The one addition is DreamForm's "Forms" entry, declared with the
    // plugin's own `Menu` helper (its documented approach): the helper
    // resolves the forms page, the active state and the `accessForms`
    // permission. It returns null for roles without access, which the
    // menu skips. The menu is a closure so it is built while the Panel
    // renders, when the current user is available.
    //
    // The area order matches Kirby's defaults. Editors get no Retour,
    // Backups or SEO entry because access is denied per role in
    // site/blueprints/users/editor.yml; unavailable areas are skipped.
    'panel' => [
        'menu' => fn () => [
            'site' => Menu::site(),
            'forms' => Menu::forms(),
            '-',
            'retour',
            'backups',
            'seo',
            '-',
            'users',
            'system',
        ],
    ],
];
